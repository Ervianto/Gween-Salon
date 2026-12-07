
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Laporan Komisi Stylist
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Rekap komisi, status pembayaran, dan riwayat payout Gween Salon.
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
                LAPORAN KOMISI STYLIST
            </p>

            <p class="text-sm text-gray-700 mt-1">
                Periode:
                {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
                -
                {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
            </p>

            @if(request('employee_id'))
                <p class="text-sm text-gray-700 mt-1">
                    Filter stylist:
                    {{ $employees->firstWhere('id', request('employee_id'))?->user?->name ?? '-' }}
                </p>
            @endif

            @if(request('status'))
                <p class="text-sm text-gray-700 mt-1">
                    Status:
                    {{ request('status') === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar' }}
                </p>
            @endif

            <div class="border-b-2 border-black mt-4"></div>

        </div>

            {{-- FILTER LAPORAN --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <form method="GET" action="{{ route('reports.commissions') }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Dari Tanggal
                            </label>
                            <input
                                type="date"
                                name="date_from"
                                value="{{ request('date_from', $dateFrom) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Sampai Tanggal
                            </label>
                            <input
                                type="date"
                                name="date_to"
                                value="{{ request('date_to', $dateTo) }}"
                                class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Stylist
                            </label>
                            <select
                                name="employee_id"
                                class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                                <option value="">Semua Stylist</option>
                                @foreach($employees as $employee)
                                    <option
                                        value="{{ $employee->id }}"
                                        @selected(request('employee_id') == $employee->id)
                                    >
                                        {{ $employee->user?->name ?? $employee->employee_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status Komisi
                            </label>
                            <select
                                name="status"
                                class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                                <option value="">Semua Status</option>
                                <option value="unpaid" @selected(request('status') === 'unpaid')>
                                    Belum Dibayar
                                </option>
                                <option value="paid" @selected(request('status') === 'paid')>
                                    Sudah Dibayar
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="flex flex-wrap gap-2 mt-5">
                        <button
                            type="submit"
                            class="px-5 py-2.5 bg-[#3B2A23] text-white rounded-lg hover:bg-[#51392F] text-sm font-medium"
                        >
                            Terapkan Filter
                        </button>

                        <a
                            href="{{ route('reports.commissions') }}"
                            class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium"
                        >
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- PERIODE LAPORAN --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 print:hidden">

                <div class="text-sm text-gray-500">
                    Periode komisi dan payout:
                    <span class="font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
                        -
                        {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2">

                    {{-- DOWNLOAD EXCEL --}}
                    <a href="{{ route('reports.commissions.export-excel', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-green-700 text-white rounded-lg hover:bg-green-800 text-sm font-medium transition">

                        <span>📊</span>
                        Download Excel
                    </a>

                    {{-- DOWNLOAD PDF --}}
                    <a href="{{ route('reports.commissions.export-pdf', request()->query()) }}"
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

            {{-- RINGKASAN KOMISI --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Ringkasan Komisi
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Total Komisi</p>
                        <p class="text-xl font-bold text-[#3B2A23] mt-2">
                            Rp {{ number_format($totalCommission, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            Komisi diperoleh pada periode ini
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Sudah Dibayar</p>
                        <p class="text-xl font-bold text-green-700 mt-2">
                            Rp {{ number_format($paidCommission, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            Berdasarkan status komisi
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Belum Dibayar</p>
                        <p class="text-xl font-bold text-red-600 mt-2">
                            Rp {{ number_format($unpaidCommission, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            Komisi masih tertunda
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Jumlah Stylist</p>
                        <p class="text-xl font-bold text-gray-800 mt-2">
                            {{ number_format($totalStylists, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            Stylist memperoleh komisi
                        </p>
                    </div>

                </div>
            </div>

            {{-- RINGKASAN PAYOUT --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Ringkasan Pembayaran Komisi
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Total Payout</p>
                        <p class="text-2xl font-bold text-[#3B2A23] mt-2">
                            Rp {{ number_format($totalPayout, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            Pembayaran berdasarkan tanggal payout
                        </p>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                        <p class="text-sm text-gray-500">Jumlah Transaksi Payout</p>
                        <p class="text-2xl font-bold text-gray-800 mt-2">
                            {{ number_format($totalPayoutTransactions, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-gray-400 mt-2">
                            Bukti pembayaran komisi
                        </p>
                    </div>

                </div>
            </div>

            {{-- REKAP PER STYLIST --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Rekap Komisi per Stylist
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Ringkasan komisi yang diperoleh setiap stylist pada periode terpilih.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Stylist
                                </th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                                    Jumlah Layanan
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Dasar Komisi
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Total Komisi
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Sudah Dibayar
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Belum Dibayar
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($stylistSummaries as $summary)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-semibold text-gray-800">
                                            {{ $summary['employee_name'] }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $summary['employee_code'] }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-center text-gray-700">
                                        {{ number_format($summary['total_services'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right text-gray-700 whitespace-nowrap">
                                        Rp {{ number_format($summary['total_base'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right font-semibold text-[#3B2A23] whitespace-nowrap">
                                        Rp {{ number_format($summary['total_commission'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right text-green-700 whitespace-nowrap">
                                        Rp {{ number_format($summary['paid_commission'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right text-red-600 whitespace-nowrap">
                                        Rp {{ number_format($summary['unpaid_commission'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Belum ada data komisi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- DETAIL KOMISI --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Detail Komisi Stylist
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Rincian komisi berdasarkan transaksi layanan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Tanggal
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Stylist
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Transaksi
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Layanan
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Dasar Komisi
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Komisi
                                </th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($commissions as $commission)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                        {{ $commission->transaction?->transaction_date?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm font-medium text-gray-800">
                                        {{ $commission->employee?->user?->name ?? $commission->employee?->employee_code ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-[#3B2A23] font-medium whitespace-nowrap">
                                        {{ $commission->transaction?->transaction_number ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $commission->transactionItem?->item_name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right text-gray-700 whitespace-nowrap">
                                        Rp {{ number_format($commission->commission_base, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right font-semibold text-gray-800 whitespace-nowrap">
                                        Rp {{ number_format($commission->commission_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        @if($commission->status === 'paid')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Sudah Dibayar
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Belum Dibayar
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Tidak ada detail komisi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($commissions->hasPages())
                    <div class="p-5 border-t border-gray-100">
                        {{ $commissions->links() }}
                    </div>
                @endif
            </div>

            {{-- RIWAYAT PAYOUT --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Riwayat Pembayaran Komisi
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Pembayaran yang benar-benar dilakukan pada periode terpilih.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Nomor Payout
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Tanggal Pembayaran
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Stylist
                                </th>
                                <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase">
                                    Metode
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                    Jumlah Dibayar
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Diproses Oleh
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($payouts as $payout)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 text-sm font-semibold text-[#3B2A23] whitespace-nowrap">
                                        {{ $payout->payout_number }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                        {{ $payout->paid_at?->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm font-medium text-gray-800">
                                        {{ $payout->employee?->user?->name ?? $payout->employee?->employee_code ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-center text-gray-700">
                                        {{ strtoupper($payout->payment_method) }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right font-semibold text-green-700 whitespace-nowrap">
                                        Rp {{ number_format($payout->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-600">
                                        {{ $payout->processor?->name ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Belum ada pembayaran komisi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($payouts->hasPages())
                    <div class="p-5 border-t border-gray-100">
                        {{ $payouts->links() }}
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
                font-size: 9px !important;
            }

            th,
            td {
                border: 1px solid #d1d5db !important;
                padding: 6px !important;
            }

            tr {
                break-inside: avoid;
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
