<x-app-layout>
<div class="p-6 space-y-6">

    {{-- KOP LAPORAN KHUSUS CETAK --}}
    <div class="hidden print:block mb-6 text-center">
        <h1 class="text-2xl font-bold text-black">
            GWEEN HAIR & BEAUTY STUDIO
        </h1>

        <p class="text-sm font-semibold text-gray-700 mt-1">
            LAPORAN LABA RUGI
        </p>

        <p class="text-sm text-gray-700 mt-1">
            Periode:
            {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
            -
            {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
        </p>

        <div class="border-b-2 border-black mt-4"></div>
    </div>

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-[#3B2A23]">
                Laporan Laba Rugi
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Ringkasan pendapatan, HPP, komisi, dan pengeluaran Gween Salon.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">

            {{-- DOWNLOAD EXCEL --}}
            <a href="{{ route('reports.profit-loss.export-excel', request()->query()) }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-green-700 text-white hover:bg-green-800 text-sm font-medium transition">
                <span>📊</span>
                Download Excel
            </a>

            {{-- DOWNLOAD PDF --}}
            <a href="{{ route('reports.profit-loss.export-pdf', request()->query()) }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-red-700 text-white hover:bg-red-800 text-sm font-medium transition">
                <span>📄</span>
                Download PDF
            </a>

            {{-- CETAK LAPORAN --}}
            <button type="button" onclick="window.print()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-[#3B2A23] text-white hover:bg-[#594034] text-sm font-medium transition">
                <span>🖨️</span>
                Cetak Laporan
            </button>

        </div>
    </div>

    {{-- FILTER PERIODE --}}
    <div class="print:hidden bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('reports.profit-loss') }}"
            class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Dari Tanggal
                </label>
                <input type="date" name="date_from"
                    value="{{ $dateFrom }}"
                    class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Sampai Tanggal
                </label>
                <input type="date" name="date_to"
                    value="{{ $dateTo }}"
                    class="w-full rounded-lg border-gray-300 focus:border-[#A88769] focus:ring-[#A88769]">
            </div>

            <div class="flex items-end">
                <button type="submit"
                    class="w-full px-4 py-2 rounded-lg bg-[#A88769] text-white hover:bg-[#927153]">
                    Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>

    {{-- PERIODE --}}
    <div class="print:hidden text-sm text-gray-500">
        Periode laporan:
        <span class="font-semibold text-[#3B2A23]">
            {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
            -
            {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
        </span>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Pendapatan Bersih</p>
            <h2 class="text-xl font-bold text-[#3B2A23] mt-2">
                Rp{{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                {{ number_format($totalTransactions) }} transaksi
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">HPP Produk</p>
            <h2 class="text-xl font-bold text-orange-600 mt-2">
                Rp{{ number_format($productCost, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                Harga modal produk terjual
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Beban Operasional</p>
            <h2 class="text-xl font-bold text-red-600 mt-2">
                Rp{{ number_format($totalExpenses, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                Pengeluaran tercatat
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Beban Komisi Stylist</p>
            <h2 class="text-xl font-bold text-orange-600 mt-2">
                Rp{{ number_format($totalCommission, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-gray-400 mt-1">
                Komisi yang diperoleh stylist
            </p>
        </div>

    </div>

    {{-- LABA BERSIH --}}
    <div class="bg-[#3B2A23] rounded-xl p-6 text-white shadow-sm">
        <p class="text-sm text-white/70">
            Hasil Laba / Rugi Periode Ini
        </p>

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mt-2">
            <div>
                <h2 class="text-3xl font-bold">
                    Rp{{ number_format(abs($netProfit), 0, ',', '.') }}
                </h2>

                <p class="text-sm mt-2 {{ $netProfit >= 0 ? 'text-green-300' : 'text-red-300' }}">
                    {{ $profitStatus }}
                </p>
            </div>

            <div class="text-sm text-white/70">
                Laba kotor:
                <span class="text-white font-semibold">
                    Rp{{ number_format($grossProfit, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- RINCIAN PENDAPATAN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-[#3B2A23] text-lg">
                Rincian Pendapatan
            </h3>
        </div>

        <div class="p-5 space-y-4">

            <div class="flex justify-between gap-4">
                <span class="text-gray-600">Pendapatan Layanan</span>
                <span class="font-semibold">
                    Rp{{ number_format($serviceRevenue, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-gray-600">Pendapatan Produk</span>
                <span class="font-semibold">
                    Rp{{ number_format($productRevenue, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-gray-600">Diskon Penjualan</span>
                <span class="font-semibold text-red-600">
                    Rp{{ number_format($totalDiscount, 0, ',', '.') }}
                </span>
            </div>

            <div class="border-t border-gray-100 pt-4 flex justify-between gap-4">
                <span class="font-bold text-[#3B2A23]">
                    Total Pendapatan Bersih
                </span>
                <span class="font-bold text-[#3B2A23]">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </span>
            </div>

        </div>
    </div>

    {{-- RINCIAN LABA KOTOR --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-[#3B2A23] text-lg">
                Perhitungan Laba Kotor
            </h3>
        </div>

        <div class="p-5 space-y-4">

            <div class="flex justify-between gap-4">
                <span class="text-gray-600">Pendapatan Bersih</span>
                <span class="font-semibold">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-gray-600">Harga Pokok Penjualan (HPP)</span>
                <span class="font-semibold text-red-600">
                    - Rp{{ number_format($productCost, 0, ',', '.') }}
                </span>
            </div>

            <div class="border-t border-gray-100 pt-4 flex justify-between gap-4">
                <span class="font-bold text-[#3B2A23]">
                    Laba Kotor
                </span>
                <span class="font-bold text-[#3B2A23]">
                    Rp{{ number_format($grossProfit, 0, ',', '.') }}
                </span>
            </div>

        </div>
    </div>

    {{-- RINCIAN BEBAN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h3 class="font-bold text-[#3B2A23] text-lg">
                Rincian Beban
            </h3>
        </div>

        <div class="p-5 space-y-4">

            <div class="flex justify-between gap-4">
                <span class="text-gray-600">Beban Komisi Stylist</span>
                <span class="font-semibold text-red-600">
                    Rp{{ number_format($totalCommission, 0, ',', '.') }}
                </span>
            </div>

            @forelse($expenseDetails as $expense)
                <div class="flex justify-between gap-4">
                    <div>
                        <p class="text-gray-600">
                            {{ $expense->category?->name ?? 'Kategori tidak tersedia' }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ number_format($expense->total_transactions) }} transaksi
                        </p>
                    </div>

                    <span class="font-semibold text-red-600">
                        Rp{{ number_format($expense->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-400">
                    Belum ada pengeluaran pada periode ini.
                </p>
            @endforelse

            <div class="border-t border-gray-100 pt-4 flex justify-between gap-4">
                <span class="font-bold text-[#3B2A23]">
                    Total Pengeluaran Operasional
                </span>
                <span class="font-bold text-red-600">
                    Rp{{ number_format($totalExpenses, 0, ',', '.') }}
                </span>
            </div>

            <div class="border-t border-gray-100 pt-4 flex justify-between gap-4">
                <span class="font-bold text-[#3B2A23]">
                    Total Beban (Komisi + Operasional)
                </span>
                <span class="font-bold text-red-600">
                    Rp{{ number_format($totalCommission + $totalExpenses, 0, ',', '.') }}
                </span>
            </div>

        </div>
    </div>

    {{-- CATATAN --}}
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
        <h4 class="font-semibold text-amber-900 mb-2">
            Catatan Laporan
        </h4>

        <ul class="text-sm text-amber-800 space-y-1 list-disc pl-5">
            <li>Pendapatan menggunakan transaksi POS dengan status paid.</li>
            <li>HPP produk menggunakan snapshot harga modal saat checkout.</li>
            <li>Komisi dihitung berdasarkan tanggal komisi diperoleh, bukan tanggal pembayaran.</li>
            <li>Pengeluaran dihitung berdasarkan tanggal transaksi pengeluaran.</li>
            <li>Transaksi lama yang belum memiliki snapshot HPP dapat membuat laba terlihat lebih tinggi.</li>
            <li>Biaya bahan layanan, pajak, penyusutan, dan gaji tetap belum termasuk jika belum dicatat.</li>
        </ul>
    </div>

</div>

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

        nav,
        aside,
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

        .p-6 {
            padding: 0 !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .rounded-xl {
            border-radius: 0 !important;
        }

        .overflow-hidden {
            overflow: visible !important;
        }

        .bg-white {
            background: white !important;
        }

        .bg-\[\#3B2A23\] {
            background: white !important;
            color: black !important;
            border: 1px solid black !important;
        }

        .text-white,
        .text-white\/70 {
            color: black !important;
        }

        .text-green-300 {
            color: black !important;
        }

        .text-red-300 {
            color: black !important;
        }

        .text-red-600 {
            color: black !important;
        }

        .text-orange-600 {
            color: black !important;
        }

        .text-amber-800,
        .text-amber-900 {
            color: black !important;
        }

        .bg-amber-50 {
            background: white !important;
        }

        .border-amber-200 {
            border-color: #999 !important;
        }

        .break-inside-avoid {
            break-inside: avoid;
        }

        a {
            color: black !important;
            text-decoration: none !important;
        }
    }
</style>
</x-app-layout>