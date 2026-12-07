<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\RevenueReportController;
use App\Http\Controllers\CommissionReportController;
use App\Http\Controllers\ProfitLossReportController;
use App\Http\Controllers\WorkScheduleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceAuditController;
use App\Http\Controllers\AttendanceReportController;
use App\Http\Controllers\PayrollSettingController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollReportController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\AuditLogController;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ABSENSI PRIBADI KARYAWAN
    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->name('attendance.self.index');
    // SLIP GAJI PRIBADI KARYAWAN
    Route::get('/slip-gaji', [PayslipController::class, 'index'])
        ->name('payslips.index');

    Route::get('/slip-gaji/{item}/download', [PayslipController::class, 'download'])
        ->name('payslips.download');

    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])
        ->name('attendance.check-in');

    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])
        ->name('attendance.check-out');

    // BOOKING & ANTREAN + PELANGGAN (Owner & Kasir)
    Route::middleware(['role:owner|kasir'])->group(function () {

        Route::resource('bookings', BookingController::class);

        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
            ->name('bookings.update-status');

        Route::post('/bookings/{booking}/payments', [BookingController::class, 'storePayment'])
            ->name('bookings.payments.store');

        Route::resource('customers', CustomerController::class);

        Route::patch('/customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])
            ->name('customers.toggle-status');

        Route::get('/pos', [PosController::class, 'index'])
            ->name('pos.index');
        
        Route::get('/pos/bookings/{booking}', [PosController::class, 'bookingDetails'])
            ->name('pos.booking-details');

        Route::post('/pos/checkout', [PosController::class, 'checkout'])
            ->name('pos.checkout');

        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])
            ->name('transactions.show');

        Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])
            ->name('transactions.receipt');

    });

    // KHUSUS OWNER
    Route::middleware(['role:owner'])->group(function () {

        // Manajemen Karyawan
        Route::resource('employees', EmployeeController::class);
        Route::patch('/employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])
            ->name('employees.toggle-status');
        Route::patch('/employees/{employee}/reset-password', [EmployeeController::class, 'resetPassword'])
            ->name('employees.reset-password');

        // Manajemen Layanan
        Route::resource('services', ServiceController::class);
        Route::patch('/services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])
            ->name('services.toggle-status');

        // Manajemen Kategori Produk
        Route::resource('product-categories', ProductCategoryController::class);
        Route::patch('/product-categories/{productCategory}/toggle-status', [ProductCategoryController::class, 'toggleStatus'])
            ->name('product-categories.toggle-status');

        // Manajemen Produk
        Route::resource('products', ProductController::class);
        Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
            ->name('products.toggle-status');

        // INVENTORY / MANAJEMEN STOK
        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index');
            Route::get('/create', [StockController::class, 'create'])->name('create');
            Route::post('/', [StockController::class, 'store'])->name('store');
            Route::get('/history', [StockController::class, 'history'])->name('history');
        });

        // MANAJEMEN KOMISI STYLIST
        Route::prefix('commissions')->name('commissions.')->group(function () {

            Route::get('/', [CommissionController::class, 'index'])
                ->name('index');

            Route::get('/payouts', [CommissionController::class, 'payouts'])
                ->name('payouts');

            Route::get('/payouts/{payout}', [CommissionController::class, 'showPayout'])
                ->name('payouts.show');

            Route::post('/payouts', [CommissionController::class, 'storePayout'])
                ->name('payouts.store');

        });
        
        // KATEGORI PENGELUARAN
            Route::resource('expense-categories', ExpenseCategoryController::class)
                ->except(['show'])
                ->names('expense-categories');
       // TRANSAKSI PENGELUARAN
        Route::resource('expenses', ExpenseController::class);

        // LAPORAN PENDAPATAN
        Route::get('/reports/revenue', [RevenueReportController::class, 'index'])
            ->name('reports.revenue');
        Route::get('/reports/revenue/export-excel', [RevenueReportController::class, 'exportExcel'])
            ->name('reports.revenue.export-excel');
        Route::get('/reports/revenue/export-pdf', [RevenueReportController::class, 'exportPdf'])
            ->name('reports.revenue.export-pdf');

        // LAPORAN KOMISI STYLIST
        Route::get('/reports/commissions', [CommissionReportController::class, 'index'])
            ->name('reports.commissions');
        Route::get('/reports/commissions/export-excel', [CommissionReportController::class, 'exportExcel'])
            ->name('reports.commissions.export-excel');
        Route::get('/reports/commissions/export-pdf', [CommissionReportController::class, 'exportPdf'])
            ->name('reports.commissions.export-pdf');

        Route::get('/reports/profit-loss', [ProfitLossReportController::class, 'index'])
            ->name('reports.profit-loss');
        Route::get('/reports/profit-loss/export-excel', [ProfitLossReportController::class, 'exportExcel'])
            ->name('reports.profit-loss.export-excel');
        Route::get('/reports/profit-loss/export-pdf', [ProfitLossReportController::class, 'exportPdf'])
            ->name('reports.profit-loss.export-pdf');

        // LAPORAN ABSENSI
        Route::get('/reports/attendance', [AttendanceReportController::class, 'index'])
            ->name('reports.attendance');
        Route::get('/reports/attendance/export-excel', [AttendanceReportController::class, 'exportExcel'])
            ->name('reports.attendance.export-excel');
        Route::get('/reports/attendance/export-pdf', [AttendanceReportController::class, 'exportPdf'])
            ->name('reports.attendance.export-pdf');
        // LAPORAN PENGGAJIAN
        Route::get('/reports/payroll', [PayrollReportController::class, 'index'])
            ->name('reports.payroll');

        Route::get('/reports/payroll/export-excel', [PayrollReportController::class, 'exportExcel'])
            ->name('reports.payroll.export-excel');

        Route::get('/reports/payroll/export-pdf', [PayrollReportController::class, 'exportPdf'])
            ->name('reports.payroll.export-pdf');

        // PENGATURAN JADWAL SHIFT
        Route::get('/attendance/schedules', [WorkScheduleController::class, 'index'])
            ->name('attendance.schedules.index');

        Route::post('/attendance/schedules', [WorkScheduleController::class, 'store'])
            ->name('attendance.schedules.store');

        Route::delete('/attendance/schedules/{schedule}', [WorkScheduleController::class, 'destroy'])
            ->name('attendance.schedules.destroy');

        // MONITORING DAN KOREKSI ABSENSI
        Route::get('/attendance/monitoring', [AttendanceController::class, 'adminIndex'])
            ->name('attendance.admin.index');

        Route::patch('/attendance/{attendance}/correction', [AttendanceController::class, 'correct'])
            ->name('attendance.correct');
            
        Route::post('/attendance/owner-record', [AttendanceController::class, 'storeOwnerAttendance'])
            ->name('attendance.owner-record');
        // RIWAYAT KOREKSI ABSENSI
        Route::get('/attendance/audits', [AttendanceAuditController::class, 'index'])
            ->name('attendance.audits.index');
        // PENGATURAN PAYROLL
        Route::get('/payroll/settings', [PayrollSettingController::class, 'index'])
            ->name('payroll.settings.index');

        Route::put('/payroll/settings', [PayrollSettingController::class, 'update'])
            ->name('payroll.settings.update');
        // PAYROLL
        Route::get('/payroll', [PayrollController::class, 'index'])
            ->name('payroll.index');
        Route::get('/payroll/create', [PayrollController::class, 'create'])
            ->name('payroll.create');
        Route::post('/payroll/preview', [PayrollController::class, 'preview'])
            ->name('payroll.preview');
        Route::post('/payroll/store', [PayrollController::class, 'store'])
            ->name('payroll.store');
        Route::get('/payroll/{payroll}', [PayrollController::class, 'show'])
            ->name('payroll.show');
        Route::put('/payroll/{payroll}/items/{item}/components', [PayrollController::class, 'updateComponents'])
            ->name('payroll.items.components.update');
        Route::post('/payroll/{payroll}/process', [PayrollController::class, 'process'])
            ->name('payroll.process');
        Route::post('/payroll/{payroll}/items/{item}/payments', [PayrollController::class, 'storePayment'])
            ->name('payroll.items.payments.store');
        Route::delete('/payroll/{payroll}', [PayrollController::class, 'destroy'])
            ->name('payroll.destroy');

        // AUDIT LOG
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->middleware('permission:audit_logs.view')
            ->name('audit-logs.index');

    });

});

require __DIR__.'/auth.php';
require __DIR__.'/settings.php';