<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Preview Payroll
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Periode:
                    {{ $dateFrom->translatedFormat('d F Y') }}
                    -
                    {{ $dateTo->translatedFormat('d F Y') }}
                </p>
            </div>

            <a href="{{ route('payroll.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Kembali
            </a>
        </div>

        {{-- RINGKASAN --}}
        @php
            $totalBasic = collect($rows)->sum('basic_salary');
            $totalCommission = collect($rows)->sum('commission.commission_amount');
            $totalIncome = collect($rows)->sum('gross_income');
            $totalDeduction = collect($rows)->sum('total_deductions');
            $totalNet = collect($rows)->sum('net_salary');
            $totalNoRecord = collect($rows)->sum('attendance.no_record_days');
            $missingHireDate = collect($rows)->where('hire_date_missing', true)->count();
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-xl border p-5">
                <p class="text-sm text-gray-500">Total Gaji Pokok</p>
                <p class="text-xl font-bold text-[#3B2A23] mt-2">
                    Rp {{ number_format($totalBasic, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-xl border p-5">
                <p class="text-sm text-gray-500">Total Komisi</p>
                <p class="text-xl font-bold text-green-700 mt-2">
                    Rp {{ number_format($totalCommission, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-xl border p-5">
                <p class="text-sm text-gray-500">Total Potongan</p>
                <p class="text-xl font-bold text-red-600 mt-2">
                    Rp {{ number_format($totalDeduction, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white rounded-xl border p-5">
                <p class="text-sm text-gray-500">Total Gaji Bersih</p>
                <p class="text-xl font-bold text-[#3B2A23] mt-2">
                    Rp {{ number_format($totalNet, 0, ',', '.') }}
                </p>
            </div>

        </div>

        {{-- PERINGATAN --}}
        @if($totalNoRecord > 0 || $missingHireDate > 0)
            <div class="bg-amber-50 border border-amber-300 rounded-xl p-4 space-y-2">
                <h3 class="font-bold text-amber-800">
                    Perlu Pemeriksaan Owner
                </h3>

                @if($totalNoRecord > 0)
                    <p class="text-sm text-amber-800">
                        Terdapat {{ $totalNoRecord }} jadwal kerja tanpa catatan absensi.
                        Data tersebut belum dihitung sebagai Alpa.
                    </p>
                @endif

                @if($missingHireDate > 0)
                    <p class="text-sm text-amber-800">
                        Terdapat {{ $missingHireDate }} karyawan yang belum memiliki tanggal mulai bekerja.
                        Gaji prorata mereka dihitung Rp 0.
                    </p>
                @endif
            </div>
        @endif

        {{-- TABEL PAYROLL --}}
        <div class="bg-white rounded-xl border shadow-sm overflow-hidden">

            <div class="p-5 border-b">
                <h2 class="font-bold text-lg text-[#3B2A23]">
                    Rincian Penggajian Karyawan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Periksa seluruh komponen sebelum Payroll diproses.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">

                    <thead class="bg-[#F8F5F0] text-[#3B2A23]">
                        <tr>
                            <th class="px-4 py-3 text-left">Karyawan</th>
                            <th class="px-4 py-3 text-center">Jadwal</th>
                            <th class="px-4 py-3 text-center">Hadir</th>
                            <th class="px-4 py-3 text-center">Terlambat</th>
                            <th class="px-4 py-3 text-center">Alpa</th>
                            <th class="px-4 py-3 text-center">Izin</th>
                            <th class="px-4 py-3 text-center">Sakit</th>
                            <th class="px-4 py-3 text-center">Cuti</th>
                            <th class="px-4 py-3 text-right">Gaji Pokok</th>
                            <th class="px-4 py-3 text-right">Komisi</th>
                            <th class="px-4 py-3 text-right">Potongan</th>
                            <th class="px-4 py-3 text-right">Gaji Bersih</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @forelse($rows as $row)
                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-800">
                                        {{ $row['employee']->user->name ?? '-' }}
                                    </div>

                                    <div class="text-xs text-gray-500">
                                        {{ $row['employee']->employee_code }}
                                        -
                                        {{ $row['employee']->position }}
                                    </div>

                                    @if($row['employee']->status === 'inactive')
                                        <span class="text-xs text-red-600">
                                            Karyawan Inactive
                                        </span>
                                    @endif

                                    @if($row['hire_date_missing'])
                                        <span class="block text-xs text-red-600">
                                            Tanggal mulai bekerja belum diisi
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $row['attendance']['total_work_days'] }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $row['attendance']['present_days'] }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $row['attendance']['late_days'] }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $row['attendance']['absence_days'] }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $row['attendance']['permission_days'] }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $row['attendance']['sick_days'] }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $row['attendance']['leave_days'] }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($row['basic_salary'], 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($row['commission']['commission_amount'], 0, ',', '.') }}

                                    <div class="text-xs text-gray-500">
                                        {{ $row['commission']['commission_count'] }} transaksi
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap text-red-600">
                                    Rp {{ number_format($row['total_deductions'], 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap font-bold text-[#3B2A23]">
                                    Rp {{ number_format($row['net_salary'], 0, ',', '.') }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="px-4 py-10 text-center text-gray-500">
                                    Tidak ada karyawan yang dapat dihitung.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                    @if(count($rows) > 0)
                        <tfoot class="bg-[#F8F5F0] font-bold">
                            <tr>
                                <td colspan="8" class="px-4 py-3 text-right">
                                    TOTAL
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalBasic, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalCommission, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalDeduction, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    Rp {{ number_format($totalNet, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>

        </div>

        {{-- CATATAN --}}
        <div class="bg-[#F8F5F0] rounded-xl border border-[#E8DCCB] p-4 text-sm text-gray-700">
            <p class="font-semibold text-[#3B2A23] mb-2">
                Catatan Perhitungan
            </p>

            <ul class="list-disc pl-5 space-y-1">
                <li>Tarif potongan Alpa: Rp {{ number_format($absenceRate, 0, ',', '.') }} per hari.</li>
                <li>Tarif potongan izin: Rp {{ number_format($permissionRate, 0, ',', '.') }} per hari.</li>
                <li>Keterlambatan tidak mengurangi gaji.</li>
                <li>Komisi yang ditampilkan hanya komisi belum dibayar dan belum dialokasikan ke Payroll.</li>
                <li>Bonus, tunjangan, pinjaman, dan potongan manual belum ditambahkan pada tahap ini.</li>
            </ul>
        </div>
                {{-- AKSI SIMPAN PAYROLL --}}
        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a
                href="{{ route('payroll.create') }}"
                class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-center"
            >
                Ubah Periode
            </a>

            @if(count($rows) > 0 && $totalNoRecord == 0 && $missingHireDate == 0)
                <form
                    action="{{ route('payroll.store') }}"
                    method="POST"
                    onsubmit="return confirm('Simpan hasil perhitungan ini sebagai Payroll Draft?')"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="date_from"
                        value="{{ $dateFrom->toDateString() }}"
                    >

                    <input
                        type="hidden"
                        name="date_to"
                        value="{{ $dateTo->toDateString() }}"
                    >

                    <button
                        type="submit"
                        class="w-full px-5 py-2.5 rounded-lg bg-[#3B2A23] text-white hover:bg-[#49372F]"
                    >
                        Simpan sebagai Draft
                    </button>
                </form>
            @else
                <button
                    type="button"
                    disabled
                    class="px-5 py-2.5 rounded-lg bg-gray-300 text-gray-500 cursor-not-allowed"
                >
                    Simpan sebagai Draft
                </button>
            @endif

        </div>

    </div>
</x-app-layout>