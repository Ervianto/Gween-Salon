<?php

namespace App\Http\Controllers;

use App\Models\PayrollItem;
use App\Models\SalonSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PayslipController extends Controller
{
    /**
     * Daftar slip gaji pribadi karyawan.
     */
    public function index()
    {
        $user = auth()->user();

        // Owner mengelola slip melalui halaman detail payroll.
        if ($user->hasRole('owner')) {
            return redirect()->route('payroll.index');
        }

        $employee = $user->employee;

        abort_unless($employee, 403);

        $items = PayrollItem::with(['payroll', 'payments'])
            ->where('employee_id', $employee->id)
            ->whereHas('payroll', function ($query) {
                $query->whereIn('status', ['processed', 'paid']);
            })
            ->latest()
            ->paginate(12);

        return view('payslips.index', compact('items'));
    }

    /**
     * Unduh PDF slip gaji.
     */
    public function download(PayrollItem $item)
    {
        $user = auth()->user();

        // Karyawan hanya boleh mengakses slip miliknya sendiri.
        if (!$user->hasRole('owner')) {
            $employee = $user->employee;

            abort_unless(
                $employee && $item->employee_id === $employee->id,
                403
            );
        }

        $item->load([
            'employee.user',
            'payroll',
            'components',
            'payments.paidBy',
        ]);

        // Slip hanya tersedia untuk payroll yang sudah diproses.
        abort_unless(
            in_array($item->payroll->status, ['processed', 'paid'], true),
            404
        );

        $settings = SalonSetting::first();

        // Ambil logo salon dari storage, dengan fallback ke logo bawaan.
        $logoPath = public_path('images/Logo Gween.png');

        if (
            $settings?->logo &&
            Storage::disk('public')->exists($settings->logo)
        ) {
            $logoPath = Storage::disk('public')->path($settings->logo);
        }

        $pdf = Pdf::loadView('payslips.pdf', compact(
            'item',
            'settings',
            'logoPath'
        ))->setPaper('a4', 'portrait');

        $filename = 'Slip-Gaji-' .
            $item->employee->employee_code . '-' .
            $item->payroll->period_name . '.pdf';

        return $pdf->download($filename);
    }
}