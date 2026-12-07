<x-app-layout>
<div class="p-6 space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#3B2A23]">
                Laporan Penggajian
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Rekap gaji, komisi, potongan, dan pembayaran pegawai.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('reports.payroll.export-excel', request()->query()) }}"
               class="px-4 py-2 rounded-lg bg-green-700 text-white text-sm font-medium hover:bg-green-800">
                Export Excel
            </a>

            <a href="{{ route('reports.payroll.export-pdf', request()->query()) }}"
               class="px-4 py-2 rounded-lg bg-red-700 text-white text-sm font-medium hover:bg-red-800">
                Export PDF
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('reports.payroll') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Dari Tanggal Periode
                </label>
                <input type="date" name="date_from"
                       value="{{ $dateFrom }}"
                       class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Sampai Tanggal Periode
                </label>
                <input type="date" name="date_to"
                       value="{{ $dateTo }}"
                       class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Status Payroll
                </label>
                <select name="status"
                        class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">Semua Status</option>
                    <option value="draft" @selected($status === 'draft')>Draft</option>
                    <option value="processed" @selected($status === 'processed')>Diproses</option>
                    <option value="paid" @selected($status === 'paid')>Lunas</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-[#49372F] text-white text-sm hover:bg-[#3B2A23]">
                    Terapkan
                </button>

                <a href="{{ route('reports.payroll') }}"
                   class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        @php
            $cards = [
                ['Payroll', $summary['payroll_count'], ''],
                ['Jumlah Data Pegawai', $summary['employee_count'], ''],
                ['Gaji Pokok', $summary['basic_salary'], 'Rp'],
                ['Komisi', $summary['commission'], 'Rp'],
                ['Tunjangan', $summary['allowances'], 'Rp'],
                ['Bonus', $summary['bonuses'], 'Rp'],
                ['Total Potongan', $summary['deductions'], 'Rp'],
                ['Gaji Bersih', $summary['net_salary'], 'Rp'],
                ['Sudah Dibayar', $summary['paid'], 'Rp'],
                ['Sisa Pembayaran', $summary['remaining'], 'Rp'],
            ];
        @endphp

        @foreach ($cards as [$label, $value, $prefix])
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="text-xl font-bold text-[#3B2A23] mt-2">
                    @if ($prefix === 'Rp')
                        Rp {{ number_format((float) $value, 0, ',', '.') }}
                    @else
                        {{ number_format((float) $value, 0, ',', '.') }}
                    @endif
                </p>
            </div>
        @endforeach

    </div>

    {{-- TABEL DETAIL --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="font-bold text-[#3B2A23]">
                Rincian Penggajian Pegawai
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8F5F0] text-[#49372F]">
                    <tr>
                        <th class="px-4 py-3 text-left">Pegawai</th>
                        <th class="px-4 py-3 text-left">Periode</th>
                        <th class="px-4 py-3 text-right">Gaji Pokok</th>
                        <th class="px-4 py-3 text-right">Komisi</th>
                        <th class="px-4 py-3 text-right">Tunjangan</th>
                        <th class="px-4 py-3 text-right">Bonus</th>
                        <th class="px-4 py-3 text-right">Potongan</th>
                        <th class="px-4 py-3 text-right">Gaji Bersih</th>
                        <th class="px-4 py-3 text-right">Dibayar</th>
                        <th class="px-4 py-3 text-right">Sisa</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $item)
                        @php
                            $paid = $item->payments->sum('amount');
                            $remaining = (float) $item->net_salary - $paid;
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800">
                                    {{ $item->employee->user->name ?? '-' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $item->employee->employee_code ?? '-' }}
                                </div>
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $item->payroll->period_name }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                Rp {{ number_format($item->basic_salary, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                Rp {{ number_format($item->commission_amount, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                Rp {{ number_format($item->allowances, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                Rp {{ number_format($item->bonuses, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap text-red-600">
                                Rp {{ number_format($item->total_deductions, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap font-semibold">
                                Rp {{ number_format($item->net_salary, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap text-green-700">
                                Rp {{ number_format($paid, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap font-semibold {{ $remaining > 0 ? 'text-red-600' : 'text-green-700' }}">
                                Rp {{ number_format($remaining, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-10 text-center text-gray-500">
                                Belum ada data penggajian pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="font-bold text-[#3B2A23]">
                Riwayat Pembayaran Gaji
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F8F5F0] text-[#49372F]">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Pegawai</th>
                        <th class="px-4 py-3 text-left">Nomor Pembayaran</th>
                        <th class="px-4 py-3 text-left">Metode</th>
                        <th class="px-4 py-3 text-left">Referensi</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @php
                        $payments = $items
                            ->flatMap(fn ($item) => $item->payments)
                            ->sortByDesc('payment_date');
                    @endphp

                    @forelse ($payments as $payment)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $payment->payment_date?->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $payment->payrollItem->employee->user->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $payment->payment_number }}
                            </td>
                            <td class="px-4 py-3 uppercase">
                                {{ $payment->payment_method }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $payment->reference_number ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap font-medium">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</x-app-layout>