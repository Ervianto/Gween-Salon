
@php
    $attendanceGroupActive = request()->routeIs('attendance.admin.*', 'attendance.schedules.*', 'attendance.audits.*');
    $commissionGroupActive = request()->routeIs('commissions.*');
    $inventoryGroupActive = request()->routeIs('inventory.*');
    $financeGroupActive = request()->routeIs('expenses.*', 'expense-categories.*');
    $payrollGroupActive = request()->routeIs('payroll.*');
    $reportsGroupActive = request()->routeIs('reports.*');
@endphp

<div id="sidebarBackdrop"
     class="fixed inset-0 z-30 hidden bg-black/40 backdrop-blur-[1px] lg:hidden"
     aria-hidden="true"></div>

<button type="button"
        id="openSidebarFloatingBtn"
        title="Buka Sidebar"
        class="fixed left-4 top-4 z-40 hidden items-center gap-2 rounded-xl border border-[#E8DCCB] bg-[#3B2A23] px-3.5 py-2.5 text-xs font-semibold text-white shadow-lg transition hover:bg-[#49372F]">
    <span>☰</span>
    <span>Menu</span>
</button>

<aside id="mainSidebar"
       data-collapsed="false"
       class="group/sidebar relative z-40 flex min-h-screen w-64 flex-shrink-0 flex-col bg-[#3B2A23] text-white transition-all duration-300 ease-in-out">

    {{-- HEADER & LOGO GWEEN SALON --}}
    <div class="flex h-24 min-h-24 items-center justify-between border-b border-white/10 px-4 flex-shrink-0">
        <div class="flex min-w-0 items-center">
            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#FAF7F2] p-1.5 shadow-sm">
                <img
                    src="{{ asset('images/Logo Gween.png') }}"
                    alt="Logo Gween Hair & Beauty Studio"
                    class="block h-full w-full object-contain"
                >
            </div>

            <div class="sidebar-label ml-3 min-w-0 transition-opacity duration-200">
                <h1 class="truncate text-lg font-bold tracking-wider text-white">
                    GWEEN
                </h1>
                <p class="truncate text-[9px] tracking-wider text-[#C4AD98]">
                    Beauty, Care & Confidence
                </p>
            </div>
        </div>

        <div class="flex items-center gap-1">
            <button type="button"
                    id="toggleSidebarCollapseBtn"
                    title="Lipat / Geser Sidebar"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-[#E8DCCB] transition hover:bg-white/10 hover:text-white">
                <span id="collapseIcon" class="text-sm font-bold">«</span>
            </button>

            <button type="button"
                    id="hideSidebarBtn"
                    title="Tutup Sidebar"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-[#E8DCCB] transition hover:bg-white/10 hover:text-white">
                <span class="text-xs font-bold">✕</span>
            </button>
        </div>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 space-y-1.5 overflow-y-auto px-3.5 py-5">

        <p class="sidebar-label mb-2 px-3 text-[10px] uppercase tracking-widest text-[#C4AD98]">
            Menu Utama
        </p>

        {{-- DASHBOARD --}}
        @can('dashboard.view')
            <a href="{{ route('dashboard') }}"
               title="Dashboard"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('dashboard') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">▦</span>
                <span class="sidebar-label truncate">Dashboard</span>
            </a>
        @endcan

        {{-- BOOKING --}}
        @hasanyrole('owner|kasir')
            <a href="{{ route('bookings.index') }}"
               title="Booking & Antrean"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('bookings.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">▣</span>
                <span class="sidebar-label truncate">Booking & Antrean</span>
            </a>
        @endhasanyrole

        {{-- KASIR / POS --}}
        @can('pos.access')
            <a href="{{ route('pos.index') }}"
               title="Kasir / POS"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('pos.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">▤</span>
                <span class="sidebar-label truncate">Kasir / POS</span>
            </a>
        @endcan

        {{-- RIWAYAT TRANSAKSI --}}
        @can('pos.access')
            <a href="{{ route('transactions.index') }}"
               title="Riwayat Transaksi"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('transactions.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">▤</span>
                <span class="sidebar-label truncate">Riwayat Transaksi</span>
            </a>
        @endcan

        {{-- PELANGGAN --}}
        @role('owner')
            <a href="{{ route('customers.index') }}"
               title="Pelanggan"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('customers.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">♙</span>
                <span class="sidebar-label truncate">Pelanggan</span>
            </a>
        @endrole

        {{-- LAYANAN --}}
        @role('owner')
            <a href="{{ route('services.index') }}"
               title="Layanan & Kategori"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('services.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">✂</span>
                <span class="sidebar-label truncate">Layanan & Kategori</span>
            </a>
        @endrole

        {{-- KATEGORI PRODUK --}}
        @can('product-categories.view')
            <a href="{{ route('product-categories.index') }}"
               title="Kategori Produk"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('product-categories.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">📦</span>
                <span class="sidebar-label truncate">Kategori Produk</span>
            </a>
        @endcan

        {{-- PRODUK --}}
        @can('products.view')
            <a href="{{ route('products.index') }}"
               title="Data Produk"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('products.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">🛍</span>
                <span class="sidebar-label truncate">Data Produk</span>
            </a>
        @endcan

        {{-- KARYAWAN --}}
        @can('employees.view')
            <a href="{{ route('employees.index') }}"
               title="Karyawan & Stylist"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('employees.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">♧</span>
                <span class="sidebar-label truncate">Karyawan & Stylist</span>
            </a>
        @endcan

        {{-- ABSENSI SAYA --}}
        @hasanyrole('kasir|karyawan')
            <a href="{{ route('attendance.self.index') }}"
            title="Absensi Saya"
            class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
            {{ request()->routeIs('attendance.self.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">â—·</span>
                <span class="sidebar-label truncate">Absensi Saya</span>
            </a>
        @endhasanyrole

                {{-- SLIP GAJI SAYA --}}
        @hasanyrole('kasir|karyawan')
            <a href="{{ route('payslips.index') }}"
               title="Slip Gaji Saya"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('payslips.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">📄</span>
                <span class="sidebar-label truncate">Slip Gaji Saya</span>
            </a>
        @endhasanyrole

        {{-- MANAJEMEN ABSENSI --}}
        @role('owner')
            <div class="sidebar-group">
                <button type="button"
                        data-submenu-toggle="submenu-attendance"
                        aria-expanded="{{ $attendanceGroupActive ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm transition
                        {{ $attendanceGroupActive ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <span class="w-5 text-center flex-shrink-0">▤</span>
                        <span class="sidebar-label truncate">Manajemen Absensi</span>
                    </span>
                    <span data-submenu-arrow="submenu-attendance"
                          class="sidebar-label text-xs transition-transform duration-200 {{ $attendanceGroupActive ? 'rotate-180' : '' }}">⌄</span>
                </button>

                <div id="submenu-attendance"
                     class="sidebar-submenu ml-4 mt-1 space-y-1 border-l border-white/20 pl-3 {{ $attendanceGroupActive ? '' : 'hidden' }}">
                    <a href="{{ route('attendance.admin.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('attendance.admin.*') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Monitoring Absensi
                    </a>
                    <a href="{{ route('attendance.schedules.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('attendance.schedules.*') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Jadwal Shift
                    </a>
                    <a href="{{ route('attendance.audits.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('attendance.audits.*') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Riwayat Koreksi
                    </a>
                </div>
            </div>
        @endrole

        {{-- PAYROLL --}}
        @role('owner')
            <div class="sidebar-group">
                <button type="button"
                        data-submenu-toggle="submenu-payroll"
                        aria-expanded="{{ $payrollGroupActive ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm transition
                        {{ $payrollGroupActive ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <span class="w-5 text-center flex-shrink-0">💰</span>
                        <span class="sidebar-label truncate">Payroll Karyawan</span>
                    </span>
                    <span data-submenu-arrow="submenu-payroll"
                          class="sidebar-label text-xs transition-transform duration-200 {{ $payrollGroupActive ? 'rotate-180' : '' }}">⌄</span>
                </button>

                <div id="submenu-payroll"
                     class="sidebar-submenu ml-4 mt-1 space-y-1 border-l border-white/20 pl-3 {{ $payrollGroupActive ? '' : 'hidden' }}">

                    <a href="{{ route('payroll.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('payroll.index', 'payroll.show') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Daftar Payroll
                    </a>

                    <a href="{{ route('payroll.create') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('payroll.create', 'payroll.preview') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        + Buat Payroll
                    </a>

                    <a href="{{ route('payroll.settings.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('payroll.settings.*') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Pengaturan Payroll
                    </a>

                </div>
            </div>
        @endrole

        {{-- KOMISI STYLIST --}}
        @role('owner')
            <div class="sidebar-group">
                <button type="button"
                        data-submenu-toggle="submenu-commissions"
                        aria-expanded="{{ $commissionGroupActive ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm transition
                        {{ $commissionGroupActive ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <span class="w-5 text-center flex-shrink-0">◇</span>
                        <span class="sidebar-label truncate">Komisi Stylist</span>
                    </span>
                    <span data-submenu-arrow="submenu-commissions"
                          class="sidebar-label text-xs transition-transform duration-200 {{ $commissionGroupActive ? 'rotate-180' : '' }}">⌄</span>
                </button>

                <div id="submenu-commissions"
                     class="sidebar-submenu ml-4 mt-1 space-y-1 border-l border-white/20 pl-3 {{ $commissionGroupActive ? '' : 'hidden' }}">
                    <a href="{{ route('commissions.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('commissions.index') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Daftar Komisi
                    </a>
                    <a href="{{ route('commissions.payouts') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('commissions.payouts*') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Riwayat Pembayaran
                    </a>
                </div>
            </div>
        @endrole

        {{-- INVENTARIS & STOK --}}
        @role('owner')
            <div class="sidebar-group">
                <button type="button"
                        data-submenu-toggle="submenu-inventory"
                        aria-expanded="{{ $inventoryGroupActive ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm transition
                        {{ $inventoryGroupActive ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <span class="w-5 text-center flex-shrink-0">▣</span>
                        <span class="sidebar-label truncate">Inventaris & Stok</span>
                    </span>
                    <span data-submenu-arrow="submenu-inventory"
                          class="sidebar-label text-xs transition-transform duration-200 {{ $inventoryGroupActive ? 'rotate-180' : '' }}">⌄</span>
                </button>

                <div id="submenu-inventory"
                     class="sidebar-submenu ml-4 mt-1 space-y-1 border-l border-white/20 pl-3 {{ $inventoryGroupActive ? '' : 'hidden' }}">
                    <a href="{{ route('inventory.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('inventory.index') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Daftar Stok
                    </a>
                    <a href="{{ route('inventory.create', ['type' => 'in']) }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('inventory.create') && request('type') === 'in' ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        + Stok Masuk
                    </a>
                    <a href="{{ route('inventory.create', ['type' => 'out']) }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('inventory.create') && request('type') === 'out' ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        − Stok Keluar
                    </a>
                    <a href="{{ route('inventory.history') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('inventory.history') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Riwayat Stok
                    </a>
                </div>
            </div>
        @endrole

        {{-- KEUANGAN --}}
        @role('owner')
            <div class="sidebar-group">
                <button type="button"
                        data-submenu-toggle="submenu-finance"
                        aria-expanded="{{ $financeGroupActive ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm transition
                        {{ $financeGroupActive ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <span class="w-5 text-center flex-shrink-0">◇</span>
                        <span class="sidebar-label truncate">Keuangan</span>
                    </span>
                    <span data-submenu-arrow="submenu-finance"
                          class="sidebar-label text-xs transition-transform duration-200 {{ $financeGroupActive ? 'rotate-180' : '' }}">⌄</span>
                </button>

                <div id="submenu-finance"
                     class="sidebar-submenu ml-4 mt-1 space-y-1 border-l border-white/20 pl-3 {{ $financeGroupActive ? '' : 'hidden' }}">
                    <a href="{{ route('expenses.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('expenses.*') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Transaksi Pengeluaran
                    </a>
                    <a href="{{ route('expense-categories.index') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('expense-categories.*') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Kategori Pengeluaran
                    </a>
                </div>
            </div>
        @endrole

        {{-- LAPORAN & CETAK --}}
        @role('owner')
            <div class="sidebar-group">
                <button type="button"
                        data-submenu-toggle="submenu-reports"
                        aria-expanded="{{ $reportsGroupActive ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-left text-sm transition
                        {{ $reportsGroupActive ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                    <span class="flex min-w-0 items-center gap-3">
                        <span class="w-5 text-center flex-shrink-0">▥</span>
                        <span class="sidebar-label truncate">Laporan & Cetak</span>
                    </span>
                    <span data-submenu-arrow="submenu-reports"
                          class="sidebar-label text-xs transition-transform duration-200 {{ $reportsGroupActive ? 'rotate-180' : '' }}">⌄</span>
                </button>

                <div id="submenu-reports"
                     class="sidebar-submenu ml-4 mt-1 space-y-1 border-l border-white/20 pl-3 {{ $reportsGroupActive ? '' : 'hidden' }}">
                    <a href="{{ route('reports.revenue') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('reports.revenue') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Laporan Pendapatan
                    </a>
                    <a href="{{ route('reports.commissions') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('reports.commissions') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Laporan Komisi Stylist
                    </a>
                    <a href="{{ route('reports.profit-loss') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('reports.profit-loss') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Laporan Laba Rugi
                    </a>
                    <a href="{{ route('reports.attendance') }}"
                       class="block rounded-lg px-3 py-2 text-xs transition
                       {{ request()->routeIs('reports.attendance') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Laporan Absensi Karyawan
                    </a>
                    <a href="{{ route('reports.payroll') }}"
                        class="block rounded-lg px-3 py-2 text-sm transition
                        {{ request()->routeIs('reports.payroll') ? 'bg-white/15 text-white font-semibold' : 'text-[#D6C3AD] hover:bg-white/10 hover:text-white' }}">
                        Laporan Penggajian
                    </a>
                </div>
            </div>
        @endrole

        {{-- AUDIT --}}
        @can('audit_logs.view')
            <a href="{{ \Illuminate\Support\Facades\Route::has('audit-logs.index') ? route('audit-logs.index') : '#' }}"
               title="Audit Log"
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
               {{ request()->routeIs('audit-logs.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                <span class="w-5 text-center flex-shrink-0">◷</span>
                <span class="sidebar-label truncate">Audit Log</span>
            </a>
        @endcan

        {{-- SETTINGS --}}
        @can('settings.manage')
            <div class="pt-4">
                <p class="sidebar-label mb-2 px-3 text-[10px] uppercase tracking-widest text-[#C4AD98]">
                    Pengaturan
                </p>

                <a href="{{ \Illuminate\Support\Facades\Route::has('settings.index') ? route('settings.index') : '#' }}"
                   title="Pengaturan Sistem"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm transition
                   {{ request()->routeIs('settings.*') ? 'bg-[#A88769] text-white font-medium' : 'text-[#E8DCCB] hover:bg-white/10 hover:text-white' }}">
                    <span class="w-5 text-center flex-shrink-0">⚙</span>
                    <span class="sidebar-label truncate">Pengaturan Sistem</span>
                </a>
            </div>
        @endcan

    </nav>

    {{-- FOOTER SIDEBAR --}}
    <div class="border-t border-white/10 px-4 py-4 flex-shrink-0">
        <p class="sidebar-label truncate text-xs text-[#C4AD98]">
            Gween Salon POS
        </p>
        <p class="sidebar-label mt-1 truncate text-[10px] text-[#A88769]">
            Version 1.0.0
        </p>
    </div>

</aside>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('mainSidebar');
        const collapseBtn = document.getElementById('toggleSidebarCollapseBtn');
        const collapseIcon = document.getElementById('collapseIcon');
        const hideBtn = document.getElementById('hideSidebarBtn');
        const openFloatingBtn = document.getElementById('openSidebarFloatingBtn');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (!sidebar) return;

        // 1. Buka-tutup submenu (accordion)
        document.querySelectorAll('[data-submenu-toggle]').forEach(button => {
            button.addEventListener('click', function () {
                const targetId = this.getAttribute('data-submenu-toggle');
                const submenu = document.getElementById(targetId);
                const arrow = sidebar.querySelector(`[data-submenu-arrow="${targetId}"]`);

                // Jika sidebar sedang dilipat ke mode ikon, buka dulu ke lebar penuh saat klik grup submenu
                if (sidebar.dataset.collapsed === 'true') {
                    setCollapsedState(false);
                }

                if (!submenu) return;

                const isHidden = submenu.classList.contains('hidden');
                submenu.classList.toggle('hidden', !isHidden);
                this.setAttribute('aria-expanded', String(isHidden));

                if (arrow) {
                    arrow.classList.toggle('rotate-180', isHidden);
                }
            });
        });

        // 2. Mode lipat / geser ke samping (icon rail w-20 vs full w-64)
        function setCollapsedState(collapsed) {
            sidebar.dataset.collapsed = String(collapsed);

            sidebar.classList.toggle('w-64', !collapsed);
            sidebar.classList.toggle('w-20', collapsed);

            sidebar.querySelectorAll('.sidebar-label').forEach(el => {
                el.classList.toggle('hidden', collapsed);
            });

            if (collapsed) {
                sidebar.querySelectorAll('.sidebar-submenu').forEach(sub => {
                    sub.classList.add('hidden');
                });
                sidebar.querySelectorAll('[data-submenu-arrow]').forEach(arr => {
                    arr.classList.remove('rotate-180');
                });
            }

            if (collapseIcon) {
                collapseIcon.textContent = collapsed ? '»' : '«';
            }
        }

        // 3. Sembunyikan penuh ke samping & munculkan tombol buka kembali
        function setHiddenState(hidden) {
            sidebar.classList.toggle('hidden', hidden);
            if (openFloatingBtn) {
                openFloatingBtn.classList.toggle('hidden', !hidden);
                openFloatingBtn.classList.toggle('flex', hidden);
            }
            if (backdrop) {
                backdrop.classList.toggle('hidden', !hidden);
            }
        }

        if (collapseBtn) {
            collapseBtn.addEventListener('click', function () {
                const isCollapsed = sidebar.dataset.collapsed === 'true';
                setCollapsedState(!isCollapsed);
            });
        }

        if (hideBtn) {
            hideBtn.addEventListener('click', function () {
                setHiddenState(true);
            });
        }

        if (openFloatingBtn) {
            openFloatingBtn.addEventListener('click', function () {
                setHiddenState(false);
                setCollapsedState(false);
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', function () {
                setHiddenState(true);
            });
        }
    });
</script>