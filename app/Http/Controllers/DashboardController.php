<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Employee;
use Carbon\Carbon;
use App\Models\BookingItemEmployee;
use App\Models\EmployeeWorkSchedule;
use App\Models\StylistCommission;
use App\Models\TransactionItemEmployee;


class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('owner')) {

            $today = Carbon::today();
            $startDate = $today->copy()->subDays(6);

            // Statistik hari ini
            $todayRevenue = Transaction::where('status', 'paid')
                ->whereDate('transaction_date', $today)
                ->sum('total_amount');

            $todayTransactions = Transaction::where('status', 'paid')
                ->whereDate('transaction_date', $today)
                ->count();

            $totalCustomers = Customer::count();

            $activeEmployees = Employee::where('status', 'active')
                ->count();

            // Omzet tujuh hari terakhir
            $revenueQuery = Transaction::where('status', 'paid')
                ->whereBetween('transaction_date', [
                    $startDate->copy()->startOfDay(),
                    $today->copy()->endOfDay(),
                ])
                ->selectRaw('DATE(transaction_date) as tanggal')
                ->selectRaw('SUM(total_amount) as omzet')
                ->groupBy('tanggal')
                ->pluck('omzet', 'tanggal');

            $revenueChart = [];

            for ($i = 0; $i < 7; $i++) {
                $date = $startDate->copy()->addDays($i);
                $key = $date->format('Y-m-d');

                $revenueChart[] = [
                    'label' => $date->format('d/m'),
                    'omzet' => (float) ($revenueQuery[$key] ?? 0),
                ];
            }

            $maxRevenue = max(
                collect($revenueChart)->pluck('omzet')->all() ?: [0]
            );

            // Lima transaksi terbaru
            $recentTransactions = Transaction::with('creator')
                ->where('status', 'paid')
                ->orderByDesc('transaction_date')
                ->limit(5)
                ->get();

            return view('dashboards.owner', compact(
                'todayRevenue',
                'todayTransactions',
                'totalCustomers',
                'activeEmployees',
                'revenueChart',
                'maxRevenue',
                'recentTransactions'
            ));
        }

        if ($user->hasRole('kasir')) {

            $today = Carbon::today();

            // Booking hari ini
            $todayBookings = \App\Models\Booking::whereDate('booking_date', $today)
                ->count();

            // Antrean yang masih aktif
            $activeQueues = \App\Models\Booking::whereDate('booking_date', $today)
                ->whereIn('status', ['upcoming', 'in_progress'])
                ->count();

            // Transaksi kasir hari ini
            $todayTransactionsQuery = Transaction::where('status', 'paid')
                ->where('created_by', $user->id)
                ->whereDate('transaction_date', $today);

            $todayTransactions = (clone $todayTransactionsQuery)->count();

            // Total penjualan kasir hari ini
            $todayRevenue = (clone $todayTransactionsQuery)->sum('total_amount');

            // Ringkasan metode pembayaran
            $paymentSummary = \App\Models\TransactionPayment::where('received_by', $user->id)
                ->whereDate('paid_at', $today)
                ->selectRaw('payment_method, SUM(amount) as total')
                ->groupBy('payment_method')
                ->pluck('total', 'payment_method');

            // Lima transaksi terakhir milik kasir
            $recentTransactions = Transaction::with('latestPayment')
                ->where('status', 'paid')
                ->where('created_by', $user->id)
                ->orderByDesc('transaction_date')
                ->limit(5)
                ->get();

            return view('dashboards.kasir', compact(
                'todayBookings',
                'activeQueues',
                'todayTransactions',
                'todayRevenue',
                'paymentSummary',
                'recentTransactions'
            ));
        }

        if ($user->hasRole('karyawan')) {

        $today = Carbon::today();
        $employee = $user->employee;

        // Jadwal kerja hari ini
        $todaySchedule = $employee
            ? $employee->workSchedules()
                ->with('workShift')
                ->whereDate('schedule_date', $today)
                ->first()
            : null;

        // Daftar booking yang melibatkan karyawan hari ini
        $assignedBookingItems = $employee
            ? BookingItemEmployee::with([
                'bookingItem.booking',
                'bookingItem.service',
            ])
                ->where('employee_id', $employee->id)
                ->whereHas('bookingItem.booking', function ($query) use ($today) {
                    $query->whereDate('booking_date', $today)
                        ->whereNotIn('status', ['cancelled', 'no_show']);
                })
                ->get()
            : collect();

        // Jumlah booking/pelanggan yang ditangani
        $todayCustomers = $assignedBookingItems
            ->pluck('bookingItem.booking.id')
            ->filter()
            ->unique()
            ->count();

        // Jumlah layanan dari transaksi yang sudah dibayar hari ini
        $completedServices = $employee
            ? TransactionItemEmployee::where('employee_id', $employee->id)
                ->whereHas('transactionItem.transaction', function ($query) use ($today) {
                    $query->where('status', 'paid')
                        ->whereDate('transaction_date', $today);
                })
                ->distinct()
                ->count('transaction_item_id')
            : 0;

        // Komisi aktual dari transaksi yang dibayar hari ini
        $todayCommission = $employee
            ? StylistCommission::where('employee_id', $employee->id)
                ->whereHas('transaction', function ($query) use ($today) {
                    $query->where('status', 'paid')
                        ->whereDate('transaction_date', $today);
                })
                ->sum('commission_amount')
            : 0;

        // Total komisi yang belum dibayarkan
        $unpaidCommission = $employee
            ? StylistCommission::where('employee_id', $employee->id)
                ->where('status', 'unpaid')
                ->sum('commission_amount')
            : 0;

        return view('dashboards.karyawan', compact(
            'todaySchedule',
            'todayCustomers',
            'completedServices',
            'todayCommission',
            'unpaidCommission',
            'assignedBookingItems'
        ));
    }

        abort(403, 'Anda tidak memiliki akses ke dashboard.');
    }
}
