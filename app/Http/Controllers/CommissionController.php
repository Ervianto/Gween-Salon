<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\StylistCommission;
use App\Models\StylistCommissionPayout;
use App\Models\StylistCommissionPayoutItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CommissionController extends Controller
{
    /**
     * Daftar komisi stylist.
     */
    public function index(Request $request)
    {
        $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'status' => ['nullable', 'in:unpaid,paid'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = StylistCommission::with([
            'employee.user',
            'transaction',
            'transactionItem',
        ]);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        
        if ($request->filled('date_from')) {
            $query->whereHas('transaction', function ($transactionQuery) use ($request) {
                $transactionQuery->whereDate(
                    'transaction_date',
                    '>=',
                    $request->date_from
                );
            });
        }

        if ($request->filled('date_to')) {
            $query->whereHas('transaction', function ($transactionQuery) use ($request) {
                $transactionQuery->whereDate(
                    'transaction_date',
                    '<=',
                    $request->date_to
                );
            });
        }

        $totalCommission = (clone $query)->sum('commission_amount');

        $unpaidCommission = (clone $query)
            ->where('status', 'unpaid')
            ->sum('commission_amount');

        $paidCommission = (clone $query)
            ->where('status', 'paid')
            ->sum('commission_amount');

        $commissions = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $employees = Employee::with('user')
            ->whereHas('commissions')
            ->orderBy('employee_code')
            ->get();

        return view('commissions.index', compact(
            'commissions',
            'employees',
            'totalCommission',
            'unpaidCommission',
            'paidCommission'
        ));
    }

    /**
     * Riwayat pembayaran komisi.
     */
    public function payouts()
    {
        $payouts = StylistCommissionPayout::with([
            'employee.user',
            'processor',
        ])
            ->latest('paid_at')
            ->paginate(15);

        return view('commissions.payouts.index', compact('payouts'));
    }

    /**
     * Detail pembayaran komisi.
     */
    public function showPayout(StylistCommissionPayout $payout)
    {
        $payout->load([
            'employee.user',
            'processor',
            'items.commission.transaction',
            'items.commission.transactionItem',
        ]);

        return view('commissions.payouts.show', compact('payout'));
    }

    /**
     * Proses pembayaran komisi stylist.
     */
    public function storePayout(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'commission_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'commission_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:stylist_commissions,id',
            ],

            'payment_method' => [
                'required',
                'in:cash,transfer,qris,debit,credit',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $payout = DB::transaction(function () use ($validated) {
            /*
             * Ambil dan kunci komisi yang dipilih.
             * Tujuannya mencegah dua proses pembayaran
             * mengambil komisi yang sama secara bersamaan.
             */
            $commissions = StylistCommission::whereIn('id', $validated['commission_ids'])
                ->where('employee_id', $validated['employee_id'])
                ->where('status', 'unpaid')
                ->whereNull('payroll_item_id')
                ->lockForUpdate()
                ->get();

            // Pastikan belum ada item payout yang terhubung pada komisi yang terkunci
            $alreadyInPayout = StylistCommissionPayoutItem::whereIn(
                'stylist_commission_id',
                $commissions->pluck('id')
            )->exists();

            /*
             * Pastikan seluruh komisi yang dipilih
             * masih tersedia dan milik stylist tersebut.
             */
            if (
                $alreadyInPayout ||
                $commissions->count() !== count($validated['commission_ids'])
            ) {
                throw ValidationException::withMessages([
                    'commission_ids' => 'Ada komisi yang sudah dibayar, masuk payroll, atau bukan milik stylist yang dipilih.',
                ]);
            }

            /*
             * Hitung total pembayaran menggunakan satuan sen
             * agar tidak terjadi selisih pembulatan.
             */
            $totalCents = $commissions->sum(function ($commission) {
                return (int) round(
                    (float) $commission->commission_amount * 100
                );
            });

            $totalAmount = $totalCents / 100;

            /*
             * Buat nomor pembayaran.
             */
            $payoutNumber = 'KMS-' .
                now()->format('Ymd-His') .
                '-' .
                Str::upper(Str::random(5));

            /*
             * Simpan data pembayaran.
             */
            $payout = StylistCommissionPayout::create([
                'payout_number' => $payoutNumber,
                'employee_id' => $validated['employee_id'],
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'paid_at' => now(),
                'notes' => $validated['notes'] ?? null,
                'processed_by' => auth()->id(),
            ]);

            /*
             * Simpan detail pembayaran dan ubah
             * status komisi menjadi paid.
             */
            $paidAt = now();

            foreach ($commissions as $commission) {
                StylistCommissionPayoutItem::create([
                    'stylist_commission_payout_id' => $payout->id,
                    'stylist_commission_id' => $commission->id,
                    'amount' => $commission->commission_amount,
                ]);

                $commission->update([
                    'status' => 'paid',
                    'paid_at' => $paidAt,
                ]);
            }

            return $payout;
        });

        return redirect()
            ->route('commissions.payouts.show', $payout)
            ->with('success', 'Pembayaran komisi berhasil disimpan.');
    }
}