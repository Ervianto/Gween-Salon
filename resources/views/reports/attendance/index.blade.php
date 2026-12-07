<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 print:hidden">

            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Laporan Absensi Karyawan
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Rekapitulasi kehadiran, keterlambatan, dan jam kerja karyawan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">

                {{-- DOWNLOAD EXCEL --}}
                <a href="{{ route('reports.attendance.export-excel', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                        bg-green-700 text-white text-sm font-semibold
                        hover:bg-green-800 transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z"/>
                    </svg>

                    Download Excel
                </a>
                {{-- DOWNLOAD PDF --}}
                <a href="{{ route('reports.attendance.export-pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                        bg-red-700 text-white text-sm font-semibold
                        hover:bg-red-800 transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z"/>
                    </svg>

                    Download PDF
                </a>
                {{-- CETAK LAPORAN --}}
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                            bg-[#3B2A23] text-white text-sm font-semibold
                            hover:bg-[#49372F] transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-12-4h12v8H6z"/>
                    </svg>

                    Cetak Laporan
                </button>
                {{-- KEMBALI --}}
                <a href="{{ route('attendance.admin.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                        border border-[#3B2A23] text-[#3B2A23]
                        text-sm font-semibold hover:bg-[#F8F5F0] transition">
                    ← Kembali ke Monitoring
                </a>

            </div>

        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="p-4 rounded-lg bg-green-50 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- FILTER PERIODE --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <form method="GET" action="{{ route('reports.attendance') }}"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Mulai
                    </label>
                    <input type="date"
                           name="date_from"
                           value="{{ $dateFrom }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Akhir
                    </label>
                    <input type="date"
                           name="date_to"
                           value="{{ $dateTo }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Karyawan
                    </label>
                    <select name="employee_id"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                        <option value="">Semua Karyawan</option>

                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                {{ (string) $employeeId === (string) $employee->id ? 'selected' : '' }}>
                                {{ $employee->employee_code }} - {{ $employee->user->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2 rounded-lg bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#5B392B] transition">
                        Tampilkan
                    </button>

                    <a href="{{ route('reports.attendance') }}"
                       class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 text-sm hover:bg-gray-50 transition">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- PERIODE LAPORAN --}}
        <div class="text-sm text-gray-500">
            Periode laporan:
            <span class="font-semibold text-gray-800">
                {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
                -
                {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
            </span>
        </div>

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- TOTAL JADWAL --}}
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Total Jadwal Kerja</p>
                <h2 class="text-2xl font-bold text-[#3B2A23] mt-2">
                    {{ $summary['total_scheduled'] }}
                </h2>
            </div>

            {{-- HADIR --}}
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Hadir Tepat Waktu</p>
                <h2 class="text-2xl font-bold text-green-600 mt-2">
                    {{ $summary['present'] }}
                </h2>
            </div>

            {{-- TERLAMBAT --}}
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Terlambat</p>
                <h2 class="text-2xl font-bold text-orange-500 mt-2">
                    {{ $summary['late'] }}
                </h2>
            </div>

            {{-- BELUM ADA CATATAN --}}
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Belum Ada Catatan</p>
                <h2 class="text-2xl font-bold text-gray-500 mt-2">
                    {{ $summary['no_record'] }}
                </h2>
            </div>

        </div>

        {{-- RINGKASAN STATUS --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-lg font-bold text-[#3B2A23] mb-4">
                Rekapitulasi Status Absensi
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">

                <div class="bg-green-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Hadir</p>
                    <p class="text-xl font-bold text-green-700 mt-1">
                        {{ $summary['present'] }}
                    </p>
                </div>

                <div class="bg-orange-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Terlambat</p>
                    <p class="text-xl font-bold text-orange-700 mt-1">
                        {{ $summary['late'] }}
                    </p>
                </div>

                <div class="bg-blue-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Izin</p>
                    <p class="text-xl font-bold text-blue-700 mt-1">
                        {{ $summary['permission'] }}
                    </p>
                </div>

                <div class="bg-purple-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Sakit</p>
                    <p class="text-xl font-bold text-purple-700 mt-1">
                        {{ $summary['sick'] }}
                    </p>
                </div>

                <div class="bg-indigo-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Cuti</p>
                    <p class="text-xl font-bold text-indigo-700 mt-1">
                        {{ $summary['leave'] }}
                    </p>
                </div>

                <div class="bg-red-50 rounded-lg p-4">
                    <p class="text-xs text-gray-500">Alpa</p>
                    <p class="text-xl font-bold text-red-700 mt-1">
                        {{ $summary['absent'] }}
                    </p>
                </div>

            </div>
        </div>

        {{-- PERSENTASE KEHADIRAN --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between gap-3 mb-3">
                <h2 class="text-lg font-bold text-[#3B2A23]">
                    Persentase Kehadiran
                </h2>

                <span class="text-xl font-bold text-[#3B2A23]">
                    {{ number_format($summary['attendance_percentage'], 2, ',', '.') }}%
                </span>
            </div>

            <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
                <div class="bg-[#A88769] h-3 rounded-full transition-all"
                     style="width: {{ min($summary['attendance_percentage'], 100) }}%">
                </div>
            </div>

            <p class="text-xs text-gray-500 mt-2">
                Total hadir dan terlambat dibandingkan seluruh jadwal kerja.
            </p>
        </div>

        {{-- TABEL DETAIL ABSENSI --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="text-lg font-bold text-[#3B2A23]">
                    Rincian Absensi Karyawan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Detail kehadiran berdasarkan jadwal kerja pada periode yang dipilih.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[#F8F5F0] text-[#3B2A23]">
                        <tr>
                            <th class="px-4 py-3 text-left">No.</th>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Kode Karyawan</th>
                            <th class="px-4 py-3 text-left">Nama Karyawan</th>
                            <th class="px-4 py-3 text-left">Shift</th>
                            <th class="px-4 py-3 text-left">Jam Masuk</th>
                            <th class="px-4 py-3 text-left">Jam Pulang</th>
                            <th class="px-4 py-3 text-left">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($rows as $row)
                            @php
                                $statusLabels = [
                                    'present' => 'Hadir',
                                    'late' => 'Terlambat',
                                    'permission' => 'Izin',
                                    'sick' => 'Sakit',
                                    'leave' => 'Cuti',
                                    'absent' => 'Alpa',
                                ];

                                $statusColors = [
                                    'present' => 'bg-green-100 text-green-700',
                                    'late' => 'bg-orange-100 text-orange-700',
                                    'permission' => 'bg-blue-100 text-blue-700',
                                    'sick' => 'bg-purple-100 text-purple-700',
                                    'leave' => 'bg-indigo-100 text-indigo-700',
                                    'absent' => 'bg-red-100 text-red-700',
                                ];

                                $status = $row['status'];
                            @endphp

                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($row['date'])->translatedFormat('d M Y') }}
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-700">
                                    {{ $row['employee']->employee_code }}
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $row['employee']->user->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $row['schedule']?->workShift?->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $row['check_in_at'] ? $row['check_in_at']->format('H:i') : '-' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $row['check_out_at'] ? $row['check_out_at']->format('H:i') : '-' }}
                                </td>

                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($status)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ $statusLabels[$status] ?? $status }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            Belum Ada Catatan
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-gray-400">
                                    Tidak ada data absensi pada periode ini.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100 text-xs text-gray-500">
                Total data: {{ $rows->count() }} baris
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
        }

        /* Sembunyikan sidebar, navigasi, dan tombol */
        aside,
        nav,
        header,
        button,
        .print\:hidden {
            display: none !important;
        }

        /* Hilangkan bayangan */
        * {
            box-shadow: none !important;
            text-shadow: none !important;
        }

        /* Konten memenuhi halaman */
        main {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Tabel laporan */
        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        th, td {
            color: black !important;
            border: 1px solid #999 !important;
            font-size: 9px !important;
            padding: 5px !important;
        }

        th {
            background: #e5e5e5 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        tr {
            page-break-inside: avoid;
        }

        thead {
            display: table-header-group;
        }

        a {
            color: black !important;
            text-decoration: none !important;
        }
    }
</style>
@endpush
</x-app-layout>