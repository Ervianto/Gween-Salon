<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\StylistCommission;
use App\Models\StylistCommissionPayout;
use Illuminate\Http\Request;
use App\Exports\CommissionReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;


class CommissionReportController extends Controller
{
    /**
     * Laporan komisi stylist dan riwayat payout.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'status' => ['nullable', 'in:unpaid,paid'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        // Default periode: bulan berjalan.
        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        /*
        |--------------------------------------------------------------------------
        | 1. QUERY KOMISI BERDASARKAN TANGGAL DIPEROLEH
        |--------------------------------------------------------------------------
        */

        
        $commissionQuery = StylistCommission::query()
            ->with([
                'employee.user',
                'transaction',
                'transactionItem',
            ])
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('transaction_date', [
                    $dateFrom . ' 00:00:00',
                    $dateTo . ' 23:59:59',
                ]);
            });
        if (!empty($validated['employee_id'])) {
            $commissionQuery->where(
                'employee_id',
                $validated['employee_id']
            );
        }

        if (!empty($validated['status'])) {
            $commissionQuery->where(
                'status',
                $validated['status']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | 2. RINGKASAN KOMISI
        |--------------------------------------------------------------------------
        */

        $totalCommission = (clone $commissionQuery)
            ->sum('commission_amount');

        $unpaidCommission = (clone $commissionQuery)
            ->where('status', 'unpaid')
            ->sum('commission_amount');

        $paidCommission = (clone $commissionQuery)
            ->where('status', 'paid')
            ->sum('commission_amount');

        $totalCommissionRecords = (clone $commissionQuery)->count();

        $totalStylists = (clone $commissionQuery)
            ->distinct('employee_id')
            ->count('employee_id');

        /*
        |--------------------------------------------------------------------------
        | 3. REKAP KOMISI PER STYLIST
        |--------------------------------------------------------------------------
        */

        $commissionRecords = (clone $commissionQuery)
            ->orderBy('employee_id')
            ->get();

        $stylistSummaries = $commissionRecords
            ->groupBy('employee_id')
            ->map(function ($commissions) {

                $employee = $commissions->first()->employee;

                return [
                    'employee_id' => $employee?->id,
                    'employee_name' => $employee?->user?->name ?? 'Stylist',
                    'employee_code' => $employee?->employee_code ?? '-',

                    'total_services' => $commissions->count(),

                    'total_base' => $commissions->sum(
                        'commission_base'
                    ),

                    'total_commission' => $commissions->sum(
                        'commission_amount'
                    ),

                    'paid_commission' => $commissions
                        ->where('status', 'paid')
                        ->sum('commission_amount'),

                    'unpaid_commission' => $commissions
                        ->where('status', 'unpaid')
                        ->sum('commission_amount'),
                ];
            })
            ->sortBy('employee_name')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 4. RIWAYAT PEMBAYARAN PAYOUT
        |--------------------------------------------------------------------------
        |
        | Payout menggunakan tanggal paid_at, bukan tanggal komisi dibuat.
        |
        */

        $payoutQuery = StylistCommissionPayout::query()
            ->with([
                'employee.user',
                'processor',
                'items.commission',
            ])
            ->whereDate('paid_at', '>=', $dateFrom)
            ->whereDate('paid_at', '<=', $dateTo);

        if (!empty($validated['employee_id'])) {
            $payoutQuery->where(
                'employee_id',
                $validated['employee_id']
            );
        }

        $totalPayout = (clone $payoutQuery)
            ->sum('total_amount');

        $totalPayoutTransactions = (clone $payoutQuery)->count();

        $payouts = $payoutQuery
            ->latest('paid_at')
            ->paginate(10, ['*'], 'payouts_page')
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | 5. DAFTAR DETAIL KOMISI
        |--------------------------------------------------------------------------
        */

        $commissions = $commissionQuery
            ->latest('created_at')
            ->paginate(10, ['*'], 'commissions_page')
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | 6. DATA FILTER
        |--------------------------------------------------------------------------
        */

        $employees = Employee::with('user')
            ->whereHas('commissions')
            ->orderBy('employee_code')
            ->get();

        return view('reports.commissions.index', compact(
            'dateFrom',
            'dateTo',
            'employees',
            'totalCommission',
            'unpaidCommission',
            'paidCommission',
            'totalCommissionRecords',
            'totalStylists',
            'stylistSummaries',
            'totalPayout',
            'totalPayoutTransactions',
            'payouts',
            'commissions'
        ));
    }

    /**
     * Download laporan komisi dalam format Excel.
     */
    public function exportExcel(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'status' => ['nullable', 'in:paid,unpaid'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        $employeeId = !empty($validated['employee_id'])
            ? (int) $validated['employee_id']
            : null;

        $status = $validated['status'] ?? null;

        $fileName = 'Laporan-Komisi-Gween-Salon-'
            . $dateFrom . '-'
            . $dateTo . '.xlsx';

        return Excel::download(
            new CommissionReportExport(
                $dateFrom,
                $dateTo,
                $employeeId,
                $status
            ),
            $fileName
        );
    }

    /**
     * Download laporan komisi dalam format PDF.
     */
    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'status' => ['nullable', 'in:paid,unpaid'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        $employeeId = !empty($validated['employee_id'])
            ? (int) $validated['employee_id']
            : null;

        $status = $validated['status'] ?? null;

        // RINCIAN KOMISI
        
        $commissions = StylistCommission::query()
            ->with([
                'employee.user',
                'transaction',
                'transactionItem',
            ])
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('transaction_date', [
                    $dateFrom . ' 00:00:00',
                    $dateTo . ' 23:59:59',
                ]);
            })
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        // RINGKASAN KOMISI
        $totalCommission = $commissions->sum('commission_amount');

        $paidCommission = $commissions
            ->where('status', 'paid')
            ->sum('commission_amount');

        $unpaidCommission = $commissions
            ->where('status', 'unpaid')
            ->sum('commission_amount');

        $totalStylists = $commissions
            ->pluck('employee_id')
            ->unique()
            ->count();

        // RINGKASAN PER STYLIST
        $stylistSummaries = $commissions->groupBy('employee_id');

        // RIWAYAT PEMBAYARAN KOMISI
        $payouts = StylistCommissionPayout::query()
            ->with([
                'employee.user',
                'processor',
            ])
            ->whereBetween('paid_at', [
                $dateFrom . ' 00:00:00',
                $dateTo . ' 23:59:59',
            ])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->latest('paid_at')
            ->get();

        $totalPayout = $payouts->sum('total_amount');

        $pdf = Pdf::loadView('reports.commissions.pdf', compact(
            'dateFrom',
            'dateTo',
            'employeeId',
            'status',
            'commissions',
            'totalCommission',
            'paidCommission',
            'unpaidCommission',
            'totalStylists',
            'stylistSummaries',
            'payouts',
            'totalPayout'
        ));

        return $pdf
            ->setPaper('a4', 'landscape')
            ->download(
                'Laporan-Komisi-Gween-Salon-'
                . $dateFrom . '-'
                . $dateTo . '.pdf'
            );
    }

}
