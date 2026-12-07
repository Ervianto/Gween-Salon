<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\PayrollReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollReportController extends Controller
{
    private function getReportData(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'status' => ['nullable', 'in:draft,processed,paid'],
        ]);

        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $status = $request->status;

        $query = Payroll::query()
            ->with([
                'items.employee.user',
                'items.components',
                'items.payments.paidBy',
                'creator',
            ]);

        if ($dateFrom) {
            $query->whereDate('date_from', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('date_to', '<=', $dateTo);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $payrolls = $query
            ->orderByDesc('date_from')
            ->get();

        $items = $payrolls->flatMap(function ($payroll) {
            return $payroll->items;
        });

        $totalPaid = $items->sum(function ($item) {
            return $item->payments->sum('amount');
        });

        $summary = [
            'payroll_count' => $payrolls->count(),
            'employee_count' => $items->count(),
            'basic_salary' => $items->sum('basic_salary'),
            'commission' => $items->sum('commission_amount'),
            'allowances' => $items->sum('allowances'),
            'bonuses' => $items->sum('bonuses'),
            'deductions' => $items->sum('total_deductions'),
            'net_salary' => $items->sum('net_salary'),
            'paid' => $totalPaid,
            'remaining' => $items->sum('net_salary') - $totalPaid,
        ];

        return compact(
            'payrolls',
            'items',
            'summary',
            'dateFrom',
            'dateTo',
            'status'
        );
    }

    public function index(Request $request)
    {
        $data = $this->getReportData($request);

        return view('reports.payroll.index', $data);
    }

    public function exportExcel(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'status' => ['nullable', 'in:draft,processed,paid'],
        ]);

        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $status = $request->status;

        $filename = 'Laporan-Penggajian-'
            . ($dateFrom ?? 'semua-periode')
            . '-sampai-'
            . ($dateTo ?? 'semua-periode')
            . '.xlsx';

        return Excel::download(
            new PayrollReportExport($dateFrom, $dateTo, $status),
            $filename
        );
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);

        $pdf = Pdf::loadView('reports.payroll.pdf', $data)
            ->setPaper('a4', 'landscape');

        $dateFrom = $data['dateFrom'] ?? 'semua-periode';
        $dateTo = $data['dateTo'] ?? 'semua-periode';

        $filename = 'Laporan-Penggajian-'
            . $dateFrom . '-sampai-' . $dateTo . '.pdf';

        return $pdf->download($filename);
    }
}
