
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Laporan Pendapatan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan penjualan, penerimaan pembayaran, dan transaksi Gween Salon.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- HEADER KHUSUS CETAK --}}
        <div class="hidden print:block mb-6 text-center">

            <h1 class="text-2xl font-bold text-black">
                GWEEN HAIR & BEAUTY STUDIO
            </h1>

            <p class="text-sm text-gray-700 mt-1">
                LAPORAN PENDAPATAN
            </p>

            <p class="text-sm text-gray-700 mt-1">
                Periode:
                {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
                -
                {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
            </p>

            <div class="border-b-2 border-black mt-4"></div>

        </div>

            {{-- FILTER PERIODE --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <form method="GET" action="{{ route('reports.revenue') }}">
                    <div class="flex flex-col md:flex-row md:items-end gap-4">
                        <div class="flex-1">
                            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">
                                Dari Tanggal
                            </label>
                            <input
                                type="date"
                                name="date_from"
                                id="date_from"
                                value="{{ request('date_from', $dateFrom) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div class="flex-1">
                            <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">
                                Sampai Tanggal
                            </label>
                            <input
                                type="date"
                                name="date_to"
                                id="date_to"
                                value="{{ request('date_to', $dateTo) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div class="flex gap-2">
                            <button
                                type="submit"
                                class="px-5 py-2.5 bg-[#3B2A23] text-white rounded-lg hover:bg-[#51392F] text-sm font-medium"
                            >
                                Terapkan
                            </button>

                            <a
                                href="{{ route('reports.revenue') }}"
                                class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium"
                            >
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- PERIODE LAPORAN --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 print:hidden">

                <div class="text-sm text-gray-500">
                    Periode laporan:
                    <span class="font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
                        -
                        {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">

                    {{-- DOWNLOAD EXCEL --}}
                    <a href="{{ route('reports.revenue.export-excel', [
                        'date_from' => $dateFrom,
                        'date_to' => $dateTo,
                    ]) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-green-700 text-white rounded-lg hover:bg-green-800 text-sm font-medium transition">

                        <span>📊</span>
                        Download Excel
                    </a>

                    {{-- DOWNLOAD PDF --}}
                    <a href="{{ route('reports.revenue.export-pdf', [
                        'date_from' => $dateFrom,
                        'date_to' => $dateTo,
                    ]) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-700 text-white rounded-lg hover:bg-red-800 text-sm font-medium transition">

                        <span>📄</span>
                        Download PDF
                    </a>

                    {{-- CETAK LAPORAN --}}
                    <button
                        type="button"
                        onclick="window.print()"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#3B2A23] text-white rounded-lg hover:bg-[#51392F] text-sm font-medium"
                    >
                        <span>▤</span>
                        Cetak Laporan
                    </button>

                </div>

            </div>

            {{-- RINGKASAN PENJUALAN --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Ringkasan Penjualan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Total Penjualan</p>
                        <p class="text-xl font-bold text-[#3B2A23] mt-2">
                            Rp {{ number_format($totalSales, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">Berdasarkan transaksi POS</p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Total Diskon</p>
                        <p class="text-xl font-bold text-red-600 mt-2">
                            Rp {{ number_format($totalDiscount, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">Potongan harga transaksi</p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Jumlah Transaksi</p>
                        <p class="text-xl font-bold text-gray-800 mt-2">
                            {{ number_format($totalTransactions, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">Transaksi berstatus paid</p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Total Uang Masuk</p>
                        <p class="text-xl font-bold text-green-700 mt-2">
                            Rp {{ number_format($totalReceived, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">DP booking + pembayaran POS</p>
                    </div>

                </div>
            </div>

            {{-- PENJUALAN LAYANAN DAN PRODUK --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Rincian Penjualan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Penjualan Layanan</p>
                                <p class="text-2xl font-bold text-[#3B2A23] mt-2">
                                    Rp {{ number_format($serviceSales, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-[#E8DCCB] flex items-center justify-center text-[#3B2A23] text-xl">
                                ✂
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Penjualan Produk</p>
                                <p class="text-2xl font-bold text-[#3B2A23] mt-2">
                                    Rp {{ number_format($productSales, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-[#E8DCCB] flex items-center justify-center text-[#3B2A23] text-xl">
                                ◈
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- RINCIAN PENERIMAAN --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Rincian Penerimaan Uang
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Penerimaan DP Booking</p>
                        <p class="text-xl font-bold text-gray-800 mt-2">
                            Rp {{ number_format($totalBookingDp, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Penerimaan Pembayaran POS</p>
                        <p class="text-xl font-bold text-gray-800 mt-2">
                            Rp {{ number_format($totalPosPayments, 0, ',', '.') }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- METODE PEMBAYARAN --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Ringkasan Metode Pembayaran
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Total pembayaran berdasarkan tanggal uang diterima.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Metode Pembayaran
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Total Penerimaan
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($paymentMethods as $payment)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-700">
                                        {{ strtoupper($payment['payment_method']) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right font-semibold text-gray-800">
                                        Rp {{ number_format($payment['total'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-8 text-center text-sm text-gray-500">
                                        Belum ada penerimaan pembayaran pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- DAFTAR TRANSAKSI --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Transaksi POS
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Daftar transaksi yang selesai dibayar pada periode laporan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    No. Transaksi
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Tanggal
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Pelanggan
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Total
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Diskon
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    DP Booking
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($transactions as $transaction)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 text-sm font-semibold text-[#3B2A23] whitespace-nowrap">
                                        {{ $transaction->transaction_number }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                        {{ $transaction->transaction_date?->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $transaction->customer_name ?? $transaction->customer?->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right font-semibold text-gray-800 whitespace-nowrap">
                                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right text-red-600 whitespace-nowrap">
                                        Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right text-gray-600 whitespace-nowrap">
                                        Rp {{ number_format($transaction->booking_dp_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Lunas
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Tidak ada transaksi POS pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transactions->hasPages())
                    <div class="p-5 border-t border-gray-100">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

@push('styles')
    <style>
        @media print {

            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                background: white !important;
                color: black !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            aside,
            nav,
            header,
            footer,
            button,
            form,
            .print\:hidden {
                display: none !important;
            }

            .print\:block {
                display: block !important;
            }

            .max-w-7xl {
                max-width: 100% !important;
            }

            .shadow-sm {
                box-shadow: none !important;
            }

            .rounded-xl {
                border-radius: 0 !important;
            }

            .overflow-hidden,
            .overflow-x-auto {
                overflow: visible !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            tr {
                break-inside: avoid;
            }

            th,
            td {
                border: 1px solid #d1d5db !important;
                padding: 7px !important;
            }

            .bg-white {
                background: white !important;
            }

            a {
                text-decoration: none !important;
                color: black !important;
            }
        }
    </style>
@endpush

</x-app-layout>
