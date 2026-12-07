
<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-[#3B2A23]">
                Absensi Saya
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Catat kehadiran dan jam kerja harian Anda.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- INFORMASI KARYAWAN --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-sm text-gray-500">Selamat bekerja,</p>
            <h2 class="text-xl font-bold text-[#3B2A23] mt-1">
                {{ $employee->user->name ?? $employee->employee_code }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $employee->employee_code }} · {{ $employee->position }}
            </p>
        </div>

        {{-- TANGGAL DAN JADWAL --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Tanggal Hari Ini</p>
                <p class="text-xl font-bold text-[#3B2A23] mt-2">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm text-gray-500">Jadwal Shift</p>

                @if ($schedule)
                    <p class="text-xl font-bold text-[#3B2A23] mt-2">
                        {{ $schedule->workShift->name }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ \Carbon\Carbon::parse($schedule->workShift->start_time)->format('H:i') }}
                        –
                        {{ \Carbon\Carbon::parse($schedule->workShift->end_time)->format('H:i') }}
                    </p>
                @else
                    <p class="font-semibold text-amber-600 mt-2">
                        Belum ada jadwal shift
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        Silakan hubungi Owner.
                    </p>
                @endif
            </div>

        </div>

        {{-- STATUS ABSENSI --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-5">

            <div>
                <h3 class="text-lg font-bold text-[#3B2A23]">
                    Status Kehadiran
                </h3>

                @if ($attendance)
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
                            'late' => 'bg-amber-100 text-amber-700',
                            'permission' => 'bg-blue-100 text-blue-700',
                            'sick' => 'bg-blue-100 text-blue-700',
                            'leave' => 'bg-purple-100 text-purple-700',
                            'absent' => 'bg-red-100 text-red-700',
                        ];
                    @endphp

                    <div class="mt-3">
                        <span class="inline-flex px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$attendance->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusLabels[$attendance->status] ?? $attendance->status }}
                        </span>
                    </div>
                @else
                    <p class="text-sm text-gray-500 mt-3">
                        Anda belum melakukan absensi hari ini.
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                {{-- CHECK IN --}}
                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm text-gray-500">Jam Masuk</p>
                    <p class="text-2xl font-bold text-[#3B2A23] mt-2">
                        {{ $attendance?->check_in_at?->format('H:i') ?? '--:--' }}
                    </p>
                </div>

                {{-- CHECK OUT --}}
                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm text-gray-500">Jam Pulang</p>
                    <p class="text-2xl font-bold text-[#3B2A23] mt-2">
                        {{ $attendance?->check_out_at?->format('H:i') ?? '--:--' }}
                    </p>
                </div>

            </div>

            {{-- TOMBOL ABSENSI --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-2">

                @if (!$attendance || !$attendance->check_in_at)
                    <form action="{{ route('attendance.check-in') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            @disabled(!$schedule)
                            class="w-full sm:w-auto px-6 py-3 rounded-lg text-white font-semibold
                            {{ $schedule ? 'bg-[#3B2A23] hover:bg-[#49372F]' : 'bg-gray-400 cursor-not-allowed' }}">
                            Check-in Sekarang
                        </button>
                    </form>

                @elseif (!$attendance->check_out_at)
                    <form action="{{ route('attendance.check-out') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="w-full sm:w-auto px-6 py-3 rounded-lg bg-[#3B2A23] hover:bg-[#49372F] text-white font-semibold">
                            Check-out Sekarang
                        </button>
                    </form>

                @else
                    <div class="rounded-lg bg-green-50 border border-green-200 px-5 py-3 text-sm font-semibold text-green-700">
                        Absensi hari ini sudah selesai.
                    </div>
                @endif

            </div>

        </div>

        <p class="text-xs text-gray-400">
            Pastikan Anda melakukan check-in saat mulai bekerja dan check-out setelah selesai bekerja.
        </p>

    </div>
</x-app-layout>
