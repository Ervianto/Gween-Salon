<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\StylistCommission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\ProfitLossReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProfitLossReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        /*
        |--------------------------------------------------------------------------
        | 1. PENDAPATAN PENJUALAN
        |--------------------------------------------------------------------------
        */

        $salesQuery = Transaction::query()
            ->where('status', 'paid')
            ->whereDate('transaction_date', '>=', $dateFrom)
            ->whereDate('transaction_date', '<=', $dateTo);

        $totalTransactions = (clone $salesQuery)->count();

        $totalRevenue = (clone $salesQuery)->sum('total_amount');

        $totalDiscount = (clone $salesQuery)->sum('discount_amount');

        /*
        |--------------------------------------------------------------------------
        | 2. RINCIAN PENJUALAN LAYANAN DAN PRODUK
        |--------------------------------------------------------------------------
        */

        $itemQuery = TransactionItem::query()
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->where('status', 'paid')
                    ->whereDate('transaction_date', '>=', $dateFrom)
                    ->whereDate('transaction_date', '<=', $dateTo);
            });

        $serviceRevenue = (clone $itemQuery)
            ->where('item_type', 'service')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        $productRevenue = (clone $itemQuery)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        /*
        |--------------------------------------------------------------------------
        | 3. HARGA POKOK PENJUALAN PRODUK
        |--------------------------------------------------------------------------
        */

        $productCost = (clone $itemQuery)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(unit_cost * quantity), 0) as total')
            ->value('total');

        /*
        |--------------------------------------------------------------------------
        | 4. LABA KOTOR
        |--------------------------------------------------------------------------
        */

        $grossProfit = (float) $totalRevenue - (float) $productCost;

        /*
        |--------------------------------------------------------------------------
        | 5. BEBAN KOMISI STYLIST
        |--------------------------------------------------------------------------
        */

        $totalCommission = StylistCommission::query()
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->sum('commission_amount');

        /*
        |--------------------------------------------------------------------------
        | 6. PENGELUARAN OPERASIONAL
        |--------------------------------------------------------------------------
        */

        $expenseQuery = Expense::query()
            ->with('category')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo);

        $totalExpenses = (clone $expenseQuery)->sum('amount');

        $expenseDetails = (clone $expenseQuery)
            ->select(
                'expense_category_id',
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(amount) as total_amount')
            )
            ->groupBy('expense_category_id')
            ->with('category')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 7. LABA BERSIH
        |--------------------------------------------------------------------------
        */

        $netProfit = $grossProfit
            - (float) $totalCommission
            - (float) $totalExpenses;

        /*
        |--------------------------------------------------------------------------
        | 8. STATUS LABA / RUGI
        |--------------------------------------------------------------------------
        */

        $profitStatus = $netProfit >= 0
            ? 'Laba'
            : 'Rugi';

        return view('reports.profit-loss.index', compact(
            'dateFrom',
            'dateTo',
            'totalTransactions',
            'totalRevenue',
            'totalDiscount',
            'serviceRevenue',
            'productRevenue',
            'productCost',
            'grossProfit',
            'totalCommission',
            'totalExpenses',
            'expenseDetails',
            'netProfit',
            'profitStatus'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT EXCEL
    |--------------------------------------------------------------------------
    */

    public function exportExcel(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        $fileName = 'Laporan-Laba-Rugi-Gween-Salon-'
            . $dateFrom . '-' . $dateTo . '.xlsx';

        return Excel::download(
            new ProfitLossReportExport($dateFrom, $dateTo),
            $fileName
        );
    }
    /*
    |--------------------------------------------------------------------------
    | EXPORT PDF
    |--------------------------------------------------------------------------
    */

    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        /*
        |--------------------------------------------------------------------------
        | 1. DATA TRANSAKSI
        |--------------------------------------------------------------------------
        */

        $transactions = Transaction::query()
            ->where('status', 'paid')
            ->whereDate('transaction_date', '>=', $dateFrom)
            ->whereDate('transaction_date', '<=', $dateTo);

        $totalTransactions = (clone $transactions)->count();

        $totalRevenue = (float) (clone $transactions)->sum('total_amount');

        $totalDiscount = (float) (clone $transactions)->sum('discount_amount');

        /*
        |--------------------------------------------------------------------------
        | 2. PENDAPATAN LAYANAN DAN PRODUK
        |--------------------------------------------------------------------------
        */

        $items = TransactionItem::query()
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->where('status', 'paid')
                    ->whereDate('transaction_date', '>=', $dateFrom)
                    ->whereDate('transaction_date', '<=', $dateTo);
            });

        $serviceRevenue = (float) (clone $items)
            ->where('item_type', 'service')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        $productRevenue = (float) (clone $items)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        /*
        |--------------------------------------------------------------------------
        | 3. HPP DAN LABA KOTOR
        |--------------------------------------------------------------------------
        */

        $productCost = (float) (clone $items)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(unit_cost * quantity), 0) as total')
            ->value('total');

        $grossProfit = $totalRevenue - $productCost;

        /*
        |--------------------------------------------------------------------------
        | 4. RINCIAN KOMISI
        |--------------------------------------------------------------------------
        */

        $commissionDetails = StylistCommission::query()
            ->with([
                'employee',
                'transaction',
                'transactionItem',
            ])
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->orderBy('created_at')
            ->get();

        $totalCommission = (float) $commissionDetails->sum('commission_amount');

        /*
        |--------------------------------------------------------------------------
        | 5. RINCIAN PENGELUARAN
        |--------------------------------------------------------------------------
        */

        $expenseDetails = Expense::query()
            ->with('category')
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->orderBy('expense_date')
            ->get();

        $totalExpenses = (float) $expenseDetails->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | 6. LABA BERSIH
        |--------------------------------------------------------------------------
        */

        $netProfit = $grossProfit - $totalCommission - $totalExpenses;

        $profitStatus = $netProfit >= 0 ? 'Laba' : 'Rugi';

        /*
        |--------------------------------------------------------------------------
        | 7. GENERATE PDF
        |--------------------------------------------------------------------------
        */

        $pdf = Pdf::loadView('reports.profit-loss.pdf', compact(
            'dateFrom',
            'dateTo',
            'totalTransactions',
            'totalRevenue',
            'totalDiscount',
            'serviceRevenue',
            'productRevenue',
            'productCost',
            'grossProfit',
            'totalCommission',
            'totalExpenses',
            'expenseDetails',
            'commissionDetails',
            'netProfit',
            'profitStatus'
        ));

        $pdf->setPaper('a4', 'landscape');

        $fileName = 'Laporan-Laba-Rugi-Gween-Salon-'
            . $dateFrom . '-' . $dateTo . '.pdf';

        return $pdf->download($fileName);
    }
}