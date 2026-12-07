<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\PayrollSetting;
use App\Models\EmployeeWorkSchedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\StylistCommission;
use Illuminate\Validation\ValidationException;
use App\Models\PayrollItem;
use App\Models\PayrollPayment;
use Illuminate\Support\Facades\Auth;
use App\Exports\PayrollReportExport;
use Maatwebsite\Excel\Facades\Excel;


class PayrollController extends Controller
{
    /**
     * Menampilkan daftar periode payroll.
     */
    public function index(Request $request)
    {
        $query = Payroll::with('creator')
            ->withCount('items')
            ->latest('date_from');

        // Filter status payroll
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nomor atau nama periode
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('payroll_number', 'like', "%{$search}%")
                    ->orWhere('period_name', 'like', "%{$search}%");
            });
        }

        $payrolls = $query->paginate(10)->withQueryString();

        return view('payroll.index', compact('payrolls'));
    }
    public function create()
    {
        return view('payroll.create');
    }

    private function calculateBasicSalary(
        float $monthlySalary,
        Carbon $dateFrom,
        Carbon $dateTo,
        ?Carbon $hireDate
    ): float {
        if (!$hireDate) {
            return 0;
        }

        $start = $dateFrom->copy()->max($hireDate);

        if ($start->gt($dateTo)) {
            return 0;
        }

        $total = 0;

        $current = $start->copy()->startOfMonth();

        while ($current->lte($dateTo)) {
            $monthStart = $current->copy()->startOfMonth();
            $monthEnd = $current->copy()->endOfMonth();

            $periodStart = $start->copy()->max($monthStart);
            $periodEnd = $dateTo->copy()->min($monthEnd);

            if ($periodStart->lte($periodEnd)) {
                $coveredDays = $periodStart->diffInDays($periodEnd) + 1;

                $daysInMonth = $monthStart->daysInMonth;

                $total += ($monthlySalary / $daysInMonth) * $coveredDays;
            }

            $current->addMonth();
        }

        return round($total, 0);
    }

    private function calculateAttendance(Employee $employee, Carbon $dateFrom, Carbon $dateTo): array
    {
        $schedules = EmployeeWorkSchedule::with('attendance')
            ->where('employee_id', $employee->id)
            ->whereBetween('schedule_date', [
                $dateFrom->toDateString(),
                $dateTo->toDateString(),
            ])
            ->get();

        $result = [
            'total_work_days' => $schedules->count(),
            'present_days' => 0,
            'late_days' => 0,
            'absence_days' => 0,
            'permission_days' => 0,
            'sick_days' => 0,
            'leave_days' => 0,
            'no_record_days' => 0,
        ];

        foreach ($schedules as $schedule) {
            if (!$schedule->attendance) {
                $result['no_record_days']++;
                continue;
            }

            switch ($schedule->attendance->status) {
                case 'present':
                    $result['present_days']++;
                    break;

                case 'late':
                    $result['late_days']++;
                    break;

                case 'absent':
                    $result['absence_days']++;
                    break;

                case 'permission':
                    $result['permission_days']++;
                    break;

                case 'sick':
                    $result['sick_days']++;
                    break;

                case 'leave':
                    $result['leave_days']++;
                    break;
            }
        }

        return $result;
    }

    
    private function calculateCommission(
        Employee $employee,
        Carbon $dateFrom,
        Carbon $dateTo
    ): array {
        
        $commissions = StylistCommission::where('employee_id', $employee->id)
            ->where('status', 'unpaid')
            ->whereNull('payroll_item_id')
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query
                    ->where('status', 'paid')
                    ->whereBetween('transaction_date', [
                        $dateFrom->copy()->startOfDay(),
                        $dateTo->copy()->endOfDay(),
                    ]);
            })
            ->lockForUpdate()
            ->get();

        return [
            'commission_amount' => round(
                (float) $commissions->sum('commission_amount'),
                2
            ),
            'commission_count' => $commissions->count(),
            'commission_ids' => $commissions->pluck('id')->all(),
        ];
    }

    private function calculatePayrollTotals(
        float $basicSalary,
        float $commissionAmount,
        float $allowances,
        float $bonuses,
        float $absenceDeduction,
        float $permissionDeduction,
        float $loanDeduction,
        float $otherDeductions
    ): array {
        $totalDeductions = round(
            $absenceDeduction +
            $permissionDeduction +
            $loanDeduction +
            $otherDeductions,
            2
        );

        $totalIncome = round(
            $basicSalary +
            $commissionAmount +
            $allowances +
            $bonuses,
            2
        );

        $netSalary = round($totalIncome - $totalDeductions, 2);

        return [
            'total_deductions' => $totalDeductions,
            'net_salary' => $netSalary,
        ];
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['required', 'date'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['integer', 'exists:employees,id'],
        ]);

        $dateFrom = Carbon::parse($validated['date_from'])->startOfDay();
        $dateTo = Carbon::parse($validated['date_to'])->endOfDay();

        // Ambil pengaturan potongan Payroll
        $setting = PayrollSetting::where('is_active', true)
            ->latest()
            ->first();

        $absenceRate = (float) ($setting->absence_deduction ?? 0);
        $permissionRate = (float) ($setting->permission_deduction ?? 0);

        // Ambil semua karyawan aktif dan karyawan inactive
        // yang dipilih secara manual oleh Owner.
        $selectedInactiveIds = collect($validated['employee_ids'] ?? [])
            ->unique()
            ->values()
            ->all();

        $employees = Employee::with('user')
            ->where(function ($query) use ($selectedInactiveIds) {
                $query->where('status', 'active');

                if (!empty($selectedInactiveIds)) {
                    $query->orWhereIn('id', $selectedInactiveIds);
                }
            })
            ->orderBy('employee_code')
            ->get();

        $rows = [];

        foreach ($employees as $employee) {

            $hireDate = $employee->hire_date
                ? Carbon::parse($employee->hire_date)
                : null;

            // Gaji pokok prorata
            $basicSalary = $this->calculateBasicSalary(
                (float) $employee->basic_salary,
                $dateFrom,
                $dateTo,
                $hireDate
            );

            // Rekap absensi
            $attendance = $this->calculateAttendance(
                $employee,
                $dateFrom,
                $dateTo
            );

            // Komisi belum dibayar
            $commission = $this->calculateCommission(
                $employee,
                $dateFrom,
                $dateTo
            );

            // Potongan absensi
            $absenceDeduction = round(
                $attendance['absence_days'] * $absenceRate,
                2
            );

            $permissionDeduction = round(
                $attendance['permission_days'] * $permissionRate,
                2
            );

            // Komponen manual sementara masih nol.
            $allowances = 0;
            $bonuses = 0;
            $loanDeduction = 0;
            $otherDeductions = 0;

            $totals = $this->calculatePayrollTotals(
                $basicSalary,
                $commission['commission_amount'],
                $allowances,
                $bonuses,
                $absenceDeduction,
                $permissionDeduction,
                $loanDeduction,
                $otherDeductions
            );

            $grossIncome = round(
                $basicSalary +
                $commission['commission_amount'] +
                $allowances +
                $bonuses,
                2
            );

            $rows[] = [
                'employee' => $employee,
                'attendance' => $attendance,
                'commission' => $commission,
                'basic_salary' => $basicSalary,
                'allowances' => $allowances,
                'bonuses' => $bonuses,
                'absence_deduction' => $absenceDeduction,
                'permission_deduction' => $permissionDeduction,
                'loan_deduction' => $loanDeduction,
                'other_deductions' => $otherDeductions,
                'gross_income' => $grossIncome,
                'total_deductions' => $totals['total_deductions'],
                'net_salary' => $totals['net_salary'],
                'hire_date_missing' => !$hireDate,
                'commission_ids' => $commission['commission_ids'],
            ];
        }

        return view('payroll.preview', compact(
            'dateFrom',
            'dateTo',
            'rows',
            'absenceRate',
            'permissionRate'
        ));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['required', 'date'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
            'employee_ids' => ['nullable', 'array'],
            'employee_ids.*' => ['integer', 'exists:employees,id'],
        ]);

        $dateFrom = Carbon::parse($validated['date_from'])->startOfDay();
        $dateTo = Carbon::parse($validated['date_to'])->endOfDay();

        try {
            $payroll = DB::transaction(function () use (
                $validated,
                $dateFrom,
                $dateTo
            ) {

                // Cegah periode Payroll bertumpang tindih.
                $overlap = Payroll::whereDate(
                    'date_from',
                    '<=',
                    $dateTo->toDateString()
                )
                    ->whereDate(
                        'date_to',
                        '>=',
                        $dateFrom->toDateString()
                    )
                    ->lockForUpdate()
                    ->exists();

                if ($overlap) {
                    throw ValidationException::withMessages([
                        'date_from' => 'Periode Payroll bertumpang tindih dengan Payroll yang sudah ada.',
                    ]);
                }

                $selectedInactiveIds = collect(
                    $validated['employee_ids'] ?? []
                )->unique()->values()->all();

                // Ambil karyawan aktif dan karyawan inactive
                // yang dipilih Owner secara manual.
                $employees = Employee::with('user')
                    ->where(function ($query) use ($selectedInactiveIds) {
                        $query->where('status', 'active');

                        if (!empty($selectedInactiveIds)) {
                            $query->orWhereIn('id', $selectedInactiveIds);
                        }
                    })
                    ->orderBy('employee_code')
                    ->get();

                if ($employees->isEmpty()) {
                    throw ValidationException::withMessages([
                        'date_from' => 'Tidak ada karyawan yang dapat dimasukkan ke Payroll.',
                    ]);
                }

                $setting = PayrollSetting::where('is_active', true)
                    ->latest()
                    ->first();

                $absenceRate = (float) ($setting->absence_deduction ?? 0);
                $permissionRate = (float) ($setting->permission_deduction ?? 0);

                $preparedItems = [];

                $totalBasic = 0;
                $totalCommission = 0;
                $totalAllowances = 0;
                $totalBonuses = 0;
                $totalDeductions = 0;
                $totalNet = 0;

                foreach ($employees as $employee) {

                    if (!$employee->hire_date) {
                        throw ValidationException::withMessages([
                            'date_from' => 'Karyawan ' .
                                $employee->employee_code .
                                ' belum memiliki tanggal mulai bekerja.',
                        ]);
                    }

                    $hireDate = Carbon::parse($employee->hire_date);

                    $basicSalary = $this->calculateBasicSalary(
                        (float) $employee->basic_salary,
                        $dateFrom,
                        $dateTo,
                        $hireDate
                    );

                    $attendance = $this->calculateAttendance(
                        $employee,
                        $dateFrom,
                        $dateTo
                    );

                    if ($attendance['no_record_days'] > 0) {
                        throw ValidationException::withMessages([
                            'date_from' => 'Karyawan ' .
                                $employee->employee_code .
                                ' memiliki ' .
                                $attendance['no_record_days'] .
                                ' jadwal tanpa catatan absensi. Lengkapi absensi sebelum menyimpan Payroll.',
                        ]);
                    }

                    
                    // Ambil dan kunci komisi yang belum dialokasikan.
                    $commissions = StylistCommission::where(
                        'employee_id',
                        $employee->id
                    )
                        ->where('status', 'unpaid')
                        ->whereNull('payroll_item_id')
                        ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                            $query
                                ->where('status', 'paid')
                                ->whereBetween('transaction_date', [
                                    $dateFrom->copy()->startOfDay(),
                                    $dateTo->copy()->endOfDay(),
                                ]);
                        })
                        ->lockForUpdate()
                        ->get();

                    $commissionAmount = round(
                        (float) $commissions->sum('commission_amount'),
                        2
                    );

                    $commissionCount = $commissions->count();

                    $absenceDeduction = round(
                        $attendance['absence_days'] * $absenceRate,
                        2
                    );

                    $permissionDeduction = round(
                        $attendance['permission_days'] * $permissionRate,
                        2
                    );

                    // Komponen manual akan diisi pada tahap berikutnya.
                    $allowances = 0;
                    $bonuses = 0;
                    $loanDeduction = 0;
                    $otherDeductions = 0;

                    $totals = $this->calculatePayrollTotals(
                        $basicSalary,
                        $commissionAmount,
                        $allowances,
                        $bonuses,
                        $absenceDeduction,
                        $permissionDeduction,
                        $loanDeduction,
                        $otherDeductions
                    );

                    if ($totals['net_salary'] < 0) {
                        throw ValidationException::withMessages([
                            'date_from' => 'Gaji bersih karyawan ' .
                                $employee->employee_code .
                                ' tidak boleh negatif.',
                        ]);
                    }

                    $preparedItems[] = [
                        'employee' => $employee,
                        'attendance' => $attendance,
                        'basic_salary' => $basicSalary,
                        'commission_amount' => $commissionAmount,
                        'commission_count' => $commissionCount,
                        'commission_ids' => $commissions->pluck('id')->all(),
                        'absence_deduction' => $absenceDeduction,
                        'permission_deduction' => $permissionDeduction,
                        'allowances' => $allowances,
                        'bonuses' => $bonuses,
                        'loan_deduction' => $loanDeduction,
                        'other_deductions' => $otherDeductions,
                        'total_deductions' => $totals['total_deductions'],
                        'net_salary' => $totals['net_salary'],
                    ];

                    $totalBasic += $basicSalary;
                    $totalCommission += $commissionAmount;
                    $totalAllowances += $allowances;
                    $totalBonuses += $bonuses;
                    $totalDeductions += $totals['total_deductions'];
                    $totalNet += $totals['net_salary'];
                }

                // Buat header Payroll.
                $payroll = Payroll::create([
                    'payroll_number' => 'PAY-' .
                        now()->format('YmdHis') .
                        '-' . random_int(100, 999),

                    'period_name' => $dateFrom->translatedFormat('d F Y') .
                        ' - ' .
                        $dateTo->translatedFormat('d F Y'),

                    'date_from' => $dateFrom->toDateString(),
                    'date_to' => $dateTo->toDateString(),
                    'status' => 'draft',

                    'total_basic_salary' => $totalBasic,
                    'total_allowances' => $totalAllowances,
                    'total_bonuses' => $totalBonuses,
                    'total_deductions' => $totalDeductions,
                    'total_net_salary' => $totalNet,

                    'created_by' => auth()->id(),
                ]);

                // Simpan rincian setiap karyawan.
                foreach ($preparedItems as $data) {

                    $attendance = $data['attendance'];

                    $item = $payroll->items()->create([
                        'employee_id' => $data['employee']->id,

                        'basic_salary' => $data['basic_salary'],

                        'commission_amount' => $data['commission_amount'],
                        'commission_count' => $data['commission_count'],

                        'absence_deduction_rate' => $absenceRate,
                        'permission_deduction_rate' => $permissionRate,

                        'total_work_days' => $attendance['total_work_days'],
                        'present_days' => $attendance['present_days'],
                        'late_days' => $attendance['late_days'],
                        'absence_days' => $attendance['absence_days'],
                        'permission_days' => $attendance['permission_days'],
                        'sick_days' => $attendance['sick_days'],
                        'leave_days' => $attendance['leave_days'],

                        'absence_deduction_total' => $data['absence_deduction'],
                        'permission_deduction_total' => $data['permission_deduction'],

                        'allowances' => $data['allowances'],
                        'bonuses' => $data['bonuses'],
                        'loan_deduction' => $data['loan_deduction'],
                        'other_deductions' => $data['other_deductions'],

                        'total_deductions' => $data['total_deductions'],
                        'net_salary' => $data['net_salary'],
                    ]);

                    // Hubungkan komisi dengan PayrollItem.
                    if (!empty($data['commission_ids'])) {
                        StylistCommission::whereIn(
                            'id',
                            $data['commission_ids']
                        )
                            ->where('status', 'unpaid')
                            ->whereNull('payroll_item_id')
                            ->update([
                                'payroll_item_id' => $item->id,
                            ]);
                    }
                }

                return $payroll;
            });

        } catch (ValidationException $e) {
            throw $e;
        }

        return redirect()
            ->route('payroll.index')
            ->with(
                'success',
                'Payroll ' . $payroll->payroll_number .
                ' berhasil disimpan sebagai Draft.'
            );
    }
    public function show(Payroll $payroll)
    {
        $payroll->load([
            'creator',
            'items.employee.user',
            'items.components',
            'items.payments.paidBy',
            'items.commissions',
        ]);

        return view('payroll.show', compact('payroll'));
    }
    public function updateComponents(Request $request, Payroll $payroll, PayrollItem $item)
    {
        // Pastikan item milik Payroll yang sedang dibuka
        abort_unless($item->payroll_id === $payroll->id, 404);

        // Komponen hanya boleh diubah saat Draft
        if ($payroll->status !== 'draft') {
            return back()->with('error', 'Komponen gaji hanya dapat diubah saat Payroll berstatus Draft.');
        }

        $validated = $request->validate([
            'components' => ['nullable', 'array'],
            'components.*.component_type' => ['required', 'in:allowance,bonus,loan,deduction'],
            'components.*.component_name' => ['required', 'string', 'max:150'],
            'components.*.amount' => ['required', 'numeric', 'min:0'],
            'components.*.notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($payroll, $item, $validated) {

            // Hapus komponen lama agar tidak terjadi duplikasi
            $item->components()->delete();

            $allowances = 0;
            $bonuses = 0;
            $loans = 0;
            $otherDeductions = 0;

            foreach ($validated['components'] ?? [] as $component) {

                $amount = (float) $component['amount'];

                // Komponen bernilai nol tidak perlu disimpan
                if ($amount <= 0) {
                    continue;
                }

                $item->components()->create($component);

                if ($component['component_type'] === 'allowance') {
                    $allowances += $amount;
                } elseif ($component['component_type'] === 'bonus') {
                    $bonuses += $amount;
                } elseif ($component['component_type'] === 'loan') {
                    $loans += $amount;
                } elseif ($component['component_type'] === 'deduction') {
                    $otherDeductions += $amount;
                }
            }

            $item->allowances = $allowances;
            $item->bonuses = $bonuses;
            $item->loan_deduction = $loans;
            $item->other_deductions = $otherDeductions;

            $item->total_deductions =
                (float) $item->absence_deduction_total +
                (float) $item->permission_deduction_total +
                $loans +
                $otherDeductions;

            $item->net_salary =
                (float) $item->basic_salary +
                (float) $item->commission_amount +
                $allowances +
                $bonuses -
                (float) $item->total_deductions;

            if ($item->net_salary < 0) {
                throw ValidationException::withMessages([
                    'components' => 'Total potongan tidak boleh melebihi total penghasilan karyawan.',
                ]);
            }

            $item->save();

            // Hitung ulang total Payroll
            $payroll->load('items');

            $payroll->total_basic_salary = $payroll->items->sum('basic_salary');
            $payroll->total_allowances = $payroll->items->sum('allowances');
            $payroll->total_bonuses = $payroll->items->sum('bonuses');
            $payroll->total_deductions = $payroll->items->sum('total_deductions');
            $payroll->total_net_salary = $payroll->items->sum('net_salary');

            $payroll->save();
        });

        return redirect()
            ->route('payroll.show', $payroll->id)
            ->with('success', 'Komponen gaji karyawan berhasil diperbarui.');
    }
    public function process(Payroll $payroll)
    {
        DB::transaction(function () use ($payroll) {

            // Kunci data Payroll agar tidak diproses bersamaan
            $lockedPayroll = Payroll::whereKey($payroll->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya Payroll Draft yang boleh diproses
            if ($lockedPayroll->status !== 'draft') {
                throw ValidationException::withMessages([
                    'payroll' => 'Payroll ini sudah pernah diproses atau sudah lunas.',
                ]);
            }

            // Ambil seluruh rincian karyawan
            $items = PayrollItem::where('payroll_id', $lockedPayroll->id)
                ->lockForUpdate()
                ->get();

            // Pastikan terdapat rincian karyawan
            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'payroll' => 'Payroll belum memiliki rincian gaji karyawan.',
                ]);
            }

            // Pastikan tidak ada gaji bersih negatif
            if ($items->contains(fn ($item) => $item->net_salary < 0)) {
                throw ValidationException::withMessages([
                    'payroll' => 'Terdapat gaji bersih negatif. Periksa kembali komponen gaji.',
                ]);
            }

            // Hitung ulang total Payroll dari rincian karyawan
            $lockedPayroll->total_basic_salary = $items->sum('basic_salary');
            $lockedPayroll->total_allowances = $items->sum('allowances');
            $lockedPayroll->total_bonuses = $items->sum('bonuses');
            $lockedPayroll->total_deductions = $items->sum('total_deductions');
            $lockedPayroll->total_net_salary = $items->sum('net_salary');

            // Ubah status menjadi Diproses
            $lockedPayroll->status = 'processed';

            $lockedPayroll->save();
        });

        return redirect()
            ->route('payroll.show', $payroll->id)
            ->with('success', 'Payroll berhasil diproses. Komponen gaji sekarang terkunci.');
    }
    public function storePayment(Request $request, Payroll $payroll, PayrollItem $item)
    {
        // Pastikan item milik Payroll yang dipilih
        abort_unless($item->payroll_id === $payroll->id, 404);

        $validated = $request->validate([
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'in:cash,transfer,qris,debit,credit'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($payroll, $item, $validated) {

            // Kunci Payroll dan item agar pembayaran tidak diproses bersamaan
            $lockedPayroll = Payroll::whereKey($payroll->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedItem = PayrollItem::whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayroll->status !== 'processed') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran hanya dapat dilakukan pada Payroll berstatus Diproses.',
                ]);
            }

            // Ambil seluruh pembayaran sebelumnya
            $payments = PayrollPayment::where('payroll_item_id', $lockedItem->id)
                ->lockForUpdate()
                ->get();

            $totalPaid = round((float) $payments->sum('amount'), 2);
            $netSalary = round((float) $lockedItem->net_salary, 2);
            $remaining = round($netSalary - $totalPaid, 2);

            if ($remaining <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Gaji karyawan ini sudah lunas.',
                ]);
            }

            $amount = round((float) $validated['amount'], 2);

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal pembayaran melebihi sisa gaji Rp ' .
                        number_format($remaining, 0, ',', '.') . '.',
                ]);
            }

            // Simpan pembayaran
            PayrollPayment::create([
                'payroll_item_id' => $lockedItem->id,
                'payment_number' => 'PAYMENT-' . now()->format('YmdHis') . '-' . strtoupper(\Illuminate\Support\Str::random(5)),
                'payment_date' => $validated['payment_date'],
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'paid_by' => Auth::id(),
            ]);

            // Periksa total pembayaran setelah pembayaran baru
            $newTotalPaid = round($totalPaid + $amount, 2);

            // Jika gaji karyawan sudah lunas, tandai komisinya sebagai paid
            if ($newTotalPaid >= $netSalary) {
                StylistCommission::where('payroll_item_id', $lockedItem->id)
                    ->where('status', 'unpaid')
                    ->update([
                        'status' => 'paid',
                        'paid_at' => now(),
                    ]);
            }

            // Periksa apakah seluruh karyawan sudah lunas
            $allItems = PayrollItem::where('payroll_id', $lockedPayroll->id)
                ->with('payments')
                ->get();

            $allPaid = $allItems->every(function ($payrollItem) {
                $paid = (float) $payrollItem->payments->sum('amount');

                return round($paid, 2) >= round((float) $payrollItem->net_salary, 2);
            });

            if ($allPaid) {
                $lockedPayroll->status = 'paid';

                $lockedPayroll->payment_date = PayrollPayment::whereHas('payrollItem', function ($query) use ($lockedPayroll) {
                    $query->where('payroll_id', $lockedPayroll->id);
                })->max('payment_date');

                $lockedPayroll->save();
            }
        });

        return redirect()
            ->route('payroll.show', $payroll->id)
            ->with('success', 'Pembayaran gaji berhasil disimpan.');
    }

    public function destroy(Payroll $payroll)
    {
        if ($payroll->status !== 'draft') {
            return redirect()
                ->route('payroll.index')
                ->with('error', 'Hanya Payroll berstatus Draft yang dapat dihapus.');
        }

        try {
            DB::transaction(function () use ($payroll) {

                $lockedPayroll = Payroll::whereKey($payroll->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedPayroll->status !== 'draft') {
                    throw ValidationException::withMessages([
                        'payroll' => 'Payroll yang sudah diproses tidak dapat dihapus.',
                    ]);
                }

                $items = PayrollItem::where('payroll_id', $lockedPayroll->id)
                    ->lockForUpdate()
                    ->get();

                // Pastikan tidak ada pembayaran pada Payroll Draft
                $hasPayments = PayrollPayment::whereIn(
                    'payroll_item_id',
                    $items->pluck('id')
                )->exists();

                if ($hasPayments) {
                    throw ValidationException::withMessages([
                        'payroll' => 'Payroll tidak dapat dihapus karena sudah memiliki riwayat pembayaran.',
                    ]);
                }

                // Lepaskan komisi agar dapat digunakan pada Payroll berikutnya
                StylistCommission::whereIn(
                    'payroll_item_id',
                    $items->pluck('id')
                )
                    ->where('status', 'unpaid')
                    ->update([
                        'payroll_item_id' => null,
                    ]);

                // Hapus Payroll beserta item dan komponennya
                $lockedPayroll->delete();
            });

            return redirect()
                ->route('payroll.index')
                ->with('success', 'Payroll Draft berhasil dihapus. Alokasi komisi telah dikembalikan.');

        } catch (ValidationException $e) {
            throw $e;
        }
    }
}