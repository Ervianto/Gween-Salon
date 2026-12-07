<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    
    
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,paid,cancelled'],
            'payment_method' => [
                'nullable',
                'in:cash,transfer,qris,debit,credit'
            ],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $transactions = Transaction::query()
            ->with([
                'customer',
                'creator',
                'payments',
            ])

            // Pencarian nomor transaksi, nama, dan nomor HP pelanggan
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('transaction_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })

            // Filter status transaksi
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })

            // Filter metode pembayaran
            ->when($request->filled('payment_method'), function ($query) use ($request) {
                $query->whereHas('payments', function ($paymentQuery) use ($request) {
                    $paymentQuery->where('payment_method', $request->payment_method);
                });
            })

            // Filter tanggal awal
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('transaction_date', '>=', $request->date_from);
            })

            // Filter tanggal akhir
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('transaction_date', '<=', $request->date_to);
            })

            ->latest('transaction_date')
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }




    public function show(Transaction $transaction)
    {
        $transaction->load([
            'customer',
            'creator',
            'booking',
            'items.employees.employee',
            'payments.receiver',
        ]);

        return view('transactions.show', compact('transaction'));
    }


    
    public function receipt(Request $request, Transaction $transaction)
    {
        $paper = $request->query('paper', '80');

        abort_unless(in_array($paper, ['58', '80'], true), 404);

        $transaction->load([
            'customer',
            'creator',
            'items.employees.employee.user',
            'payments',
        ]);

        $settings = \App\Models\SalonSetting::first();

        return view('transactions.receipt', compact(
            'transaction',
            'paper',
            'settings'
        ));
    }

}
