<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\TransactionPayment;
use App\Models\BookingPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\RevenueReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class RevenueReportController extends Controller
{
    /**
     * Laporan pendapatan dan penerimaan uang.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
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
        | 1. Ringkasan Penjualan POS
        |--------------------------------------------------------------------------
        */

        $salesQuery = Transaction::query()
            ->where('status', 'paid')
            ->whereDate('transaction_date', '>=', $dateFrom)
            ->whereDate('transaction_date', '<=', $dateTo);

        $totalSales = (clone $salesQuery)->sum('total_amount');

        $totalDiscount = (clone $salesQuery)->sum('discount_amount');

        $totalTransactions = (clone $salesQuery)->count();

        /*
        |--------------------------------------------------------------------------
        | 2. Penjualan Layanan dan Produk
        |--------------------------------------------------------------------------
        */

        $itemQuery = TransactionItem::query()
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->where('status', 'paid')
                    ->whereDate('transaction_date', '>=', $dateFrom)
                    ->whereDate('transaction_date', '<=', $dateTo);
            });

        $serviceSales = (clone $itemQuery)
            ->where('item_type', 'service')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        $productSales = (clone $itemQuery)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        /*
        |--------------------------------------------------------------------------
        | 3. Penerimaan DP Booking
        |--------------------------------------------------------------------------
        */

        $bookingPayments = BookingPayment::query()
            ->whereDate('paid_at', '>=', $dateFrom)
            ->whereDate('paid_at', '<=', $dateTo);

        $totalBookingDp = (clone $bookingPayments)->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | 4. Penerimaan Pembayaran POS
        |--------------------------------------------------------------------------
        */

        $transactionPayments = TransactionPayment::query()
            ->whereDate('paid_at', '>=', $dateFrom)
            ->whereDate('paid_at', '<=', $dateTo)
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid');
            });

        $totalPosPayments = (clone $transactionPayments)->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | 5. Total Uang Masuk
        |--------------------------------------------------------------------------
        */

        $totalReceived = $totalBookingDp + $totalPosPayments;

        /*
        |--------------------------------------------------------------------------
        | 6. Ringkasan Metode Pembayaran
        |--------------------------------------------------------------------------
        */

        $bookingPaymentMethods = BookingPayment::query()
            ->whereDate('paid_at', '>=', $dateFrom)
            ->whereDate('paid_at', '<=', $dateTo)
            ->select(
                'payment_method',
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('payment_method')
            ->get();

        $posPaymentMethods = TransactionPayment::query()
            ->whereDate('paid_at', '>=', $dateFrom)
            ->whereDate('paid_at', '<=', $dateTo)
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid');
            })
            ->select(
                'payment_method',
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('payment_method')
            ->get();

        $paymentMethods = $bookingPaymentMethods
            ->concat($posPaymentMethods)
            ->groupBy('payment_method')
            ->map(function ($payments, $method) {
                return [
                    'payment_method' => $method,
                    'total' => $payments->sum('total'),
                ];
            })
            ->sortByDesc('total')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 7. Daftar Transaksi
        |--------------------------------------------------------------------------
        */

        $transactions = Transaction::query()
            ->with([
                'customer',
                'creator',
                'payments',
            ])
            ->where('status', 'paid')
            ->whereDate('transaction_date', '>=', $dateFrom)
            ->whereDate('transaction_date', '<=', $dateTo)
            ->latest('transaction_date')
            ->paginate(15)
            ->withQueryString();

        return view('reports.revenue.index', compact(
            'dateFrom',
            'dateTo',
            'totalSales',
            'totalDiscount',
            'totalTransactions',
            'serviceSales',
            'productSales',
            'totalBookingDp',
            'totalPosPayments',
            'totalReceived',
            'paymentMethods',
            'transactions'
        ));
    }
    /**
     * Download laporan pendapatan dalam format Excel.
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

        $fileName = 'Laporan-Pendapatan-Gween-Salon-'
            . $dateFrom . '-'
            . $dateTo . '.xlsx';

        return Excel::download(
            new RevenueReportExport($dateFrom, $dateTo),
            $fileName
        );
    }

    /**
     * Download laporan pendapatan dalam format PDF.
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

        // TRANSAKSI PENJUALAN
        $transactions = Transaction::query()
            ->with(['customer', 'creator', 'payments'])
            ->where('status', 'paid')
            ->whereBetween(DB::raw('DATE(transaction_date)'), [
                $dateFrom,
                $dateTo,
            ])
            ->latest('transaction_date')
            ->get();

        $totalTransactions = $transactions->count();
        $totalSales = $transactions->sum('total_amount');
        $totalDiscount = $transactions->sum('discount_amount');

        // PENJUALAN LAYANAN
        $serviceRevenue = TransactionItem::query()
            ->where('item_type', 'service')
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->where('status', 'paid')
                    ->whereBetween(DB::raw('DATE(transaction_date)'), [
                        $dateFrom,
                        $dateTo,
                    ]);
            })
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        // PENJUALAN PRODUK
        $productRevenue = TransactionItem::query()
            ->where('item_type', 'product')
            ->whereHas('transaction', function ($query) use ($dateFrom, $dateTo) {
                $query->where('status', 'paid')
                    ->whereBetween(DB::raw('DATE(transaction_date)'), [
                        $dateFrom,
                        $dateTo,
                    ]);
            })
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        // PENERIMAAN DP BOOKING
        $bookingPayments = BookingPayment::query()
            ->with('booking')
            ->whereBetween(DB::raw('DATE(paid_at)'), [
                $dateFrom,
                $dateTo,
            ])
            ->orderBy('paid_at')
            ->get();

        $totalDp = $bookingPayments->sum('amount');

        // PENERIMAAN PEMBAYARAN POS
        $posPayments = TransactionPayment::query()
            ->with('transaction')
            ->whereBetween(DB::raw('DATE(paid_at)'), [
                $dateFrom,
                $dateTo,
            ])
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid');
            })
            ->orderBy('paid_at')
            ->get();

        $totalPos = $posPayments->sum('amount');

        $totalReceipts = $totalDp + $totalPos;

        $pdf = Pdf::loadView('reports.revenue.pdf', compact(
            'dateFrom',
            'dateTo',
            'transactions',
            'totalTransactions',
            'totalSales',
            'totalDiscount',
            'serviceRevenue',
            'productRevenue',
            'bookingPayments',
            'posPayments',
            'totalDp',
            'totalPos',
            'totalReceipts'
        ));

        return $pdf
            ->setPaper('a4', 'landscape')
            ->download(
                'Laporan-Pendapatan-Gween-Salon-'
                . $dateFrom . '-'
                . $dateTo . '.pdf'
            );
    }

}
