
<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Monitoring Absensi Karyawan
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Pantau kehadiran, jam masuk, dan jam pulang seluruh karyawan.
                </p>
            </div>

            <a href="{{ route('attendance.audits.index') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg
                    bg-[#3B2A23] text-white text-sm font-semibold
                    hover:bg-[#5B392B] transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>

                Riwayat Koreksi
            </a>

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

        {{-- FILTER --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <form method="GET" action="{{ route('attendance.admin.index') }}"
                class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Absensi
                    </label>
                    <input type="date" name="date" value="{{ $date }}"
                        class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Karyawan
                    </label>
                    <select name="employee_id"
                        class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Semua Karyawan</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected((string) $employeeId === (string) $employee->id)>
                                {{ $employee->user->name ?? $employee->employee_code }}
                                ({{ $employee->employee_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#49372F]">
                        Terapkan
                    </button>

                    <a href="{{ route('attendance.admin.index') }}"
                        class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- RINGKASAN --}}
        @php
            $allAttendances = $schedules
                ->pluck('attendance')
                ->filter()
                ->concat($otherAttendances);

            $countStatus = fn ($status) => $allAttendances
                ->where('status', $status)
                ->count();

            $notCheckedIn = $schedules
                ->filter(fn ($schedule) => !$schedule->attendance?->check_in_at)
                ->count();
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">

            <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                <p class="text-xs text-gray-500">Total Absensi</p>
                <p class="text-2xl font-bold text-[#3B2A23] mt-2">
                    {{ $allAttendances->count() }}
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                <p class="text-xs text-gray-500">Hadir</p>
                <p class="text-2xl font-bold text-green-600 mt-2">
                    {{ $countStatus('present') }}
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                <p class="text-xs text-gray-500">Terlambat</p>
                <p class="text-2xl font-bold text-amber-600 mt-2">
                    {{ $countStatus('late') }}
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                <p class="text-xs text-gray-500">Izin / Sakit / Cuti</p>
                <p class="text-2xl font-bold text-blue-600 mt-2">
                    {{ $countStatus('permission') + $countStatus('sick') + $countStatus('leave') }}
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                <p class="text-xs text-gray-500">Belum Check-in</p>
                <p class="text-2xl font-bold text-red-600 mt-2">
                    {{ $notCheckedIn }}
                </p>
            </div>

        </div>

        {{-- TABEL JADWAL DAN ABSENSI --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-[#3B2A23]">
                    Daftar Kehadiran Berdasarkan Jadwal
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8F5F0] text-[#3B2A23]">
                        <tr>
                            <th class="px-5 py-3">Karyawan</th>
                            <th class="px-5 py-3">Shift</th>
                            <th class="px-5 py-3">Jam Masuk</th>
                            <th class="px-5 py-3">Jam Pulang</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($schedules as $schedule)
                            @php
                                $attendance = $schedule->attendance;

                                $labels = [
                                    'present' => 'Hadir',
                                    'late' => 'Terlambat',
                                    'permission' => 'Izin',
                                    'sick' => 'Sakit',
                                    'leave' => 'Cuti',
                                    'absent' => 'Alpa',
                                ];

                                $colors = [
                                    'present' => 'bg-green-100 text-green-700',
                                    'late' => 'bg-amber-100 text-amber-700',
                                    'permission' => 'bg-blue-100 text-blue-700',
                                    'sick' => 'bg-blue-100 text-blue-700',
                                    'leave' => 'bg-purple-100 text-purple-700',
                                    'absent' => 'bg-red-100 text-red-700',
                                ];
                            @endphp

                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $schedule->employee->user->name ?? $schedule->employee->employee_code }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ $schedule->employee->employee_code }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-700">
                                        {{ $schedule->workShift->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($schedule->workShift->start_time)->format('H:i') }}
                                        –
                                        {{ \Carbon\Carbon::parse($schedule->workShift->end_time)->format('H:i') }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    {{ $attendance?->check_in_at?->format('H:i') ?? '--:--' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $attendance?->check_out_at?->format('H:i') ?? '--:--' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($attendance)
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$attendance->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $labels[$attendance->status] ?? $attendance->status }}
                                        </span>
                                    @else
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            Belum Absen
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if ($attendance)
                                        <a href="{{ route('attendance.admin.index', ['date' => $date]) }}#koreksi-{{ $attendance->id }}"
                                            class="text-[#8B654D] hover:underline font-semibold">
                                            Koreksi
                                        </a>
                                    @else
                                        <span class="text-gray-400">Belum ada data</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                    Belum ada jadwal karyawan pada tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


        {{-- PENCATATAN STATUS OLEH OWNER --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 space-y-5">

            <div>
                <h2 class="text-lg font-bold text-[#3B2A23]">
                    Pencatatan Ketidakhadiran
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Owner dapat mencatat izin, sakit, cuti, atau alpa untuk karyawan yang belum melakukan check-in.
                </p>
            </div>

            @php
                $schedulesWithoutAttendance = $schedules
                    ->filter(fn ($schedule) => !$schedule->attendance);
            @endphp

            @forelse ($schedulesWithoutAttendance as $schedule)

                <form action="{{ route('attendance.owner-record') }}"
                    method="POST"
                    class="border border-gray-200 rounded-lg p-4 grid grid-cols-1 md:grid-cols-2 gap-4">

                    @csrf

                    <input type="hidden" name="schedule_id"
                        value="{{ $schedule->id }}">

                    <div class="md:col-span-2">
                        <p class="font-semibold text-gray-800">
                            {{ $schedule->employee->user->name ?? $schedule->employee->employee_code }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $schedule->employee->employee_code }}
                            · {{ $schedule->workShift->name }}
                            ({{ \Carbon\Carbon::parse($schedule->workShift->start_time)->format('H:i') }}
                            – {{ \Carbon\Carbon::parse($schedule->workShift->end_time)->format('H:i') }})
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Status Kehadiran
                        </label>

                        <select name="status" required
                            class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">Pilih Status</option>
                            <option value="permission">Izin</option>
                            <option value="sick">Sakit</option>
                            <option value="leave">Cuti</option>
                            <option value="absent">Alpa</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Alasan / Keterangan
                        </label>

                        <input type="text" name="reason" required maxlength="1000"
                            placeholder="Contoh: Karyawan izin keperluan keluarga"
                            class="w-full rounded-lg border-gray-300 text-sm">
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                            onclick="return confirm('Catat status kehadiran karyawan ini?')"
                            class="px-5 py-2.5 rounded-lg bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#49372F]">
                            Simpan Status
                        </button>
                    </div>

                </form>

            @empty

                <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                    Tidak ada karyawan dengan jadwal yang belum memiliki data absensi.
                </div>

            @endforelse

        </div>

        {{-- ABSENSI TANPA JADWAL --}}
        @if ($otherAttendances->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="font-bold text-[#3B2A23]">
                        Absensi Tanpa Jadwal Shift
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#F8F5F0] text-[#3B2A23]">
                            <tr>
                                <th class="px-5 py-3">Karyawan</th>
                                <th class="px-5 py-3">Jam Masuk</th>
                                <th class="px-5 py-3">Jam Pulang</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Koreksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($otherAttendances as $attendance)
                                <tr>
                                    <td class="px-5 py-4">
                                        {{ $attendance->employee->user->name ?? $attendance->employee->employee_code }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $attendance->check_in_at?->format('H:i') ?? '--:--' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $attendance->check_out_at?->format('H:i') ?? '--:--' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ [
                                            'present' => 'Hadir',
                                            'late' => 'Terlambat',
                                            'permission' => 'Izin',
                                            'sick' => 'Sakit',
                                            'leave' => 'Cuti',
                                            'absent' => 'Alpa',
                                        ][$attendance->status] ?? $attendance->status }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('attendance.admin.index', ['date' => $date]) }}#koreksi-{{ $attendance->id }}"
                                            class="text-[#8B654D] hover:underline font-semibold">
                                            Koreksi
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- FORM KOREKSI --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 space-y-5">
            <div>
                <h2 class="text-lg font-bold text-[#3B2A23]">
                    Koreksi Data Absensi
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Setiap perubahan akan tersimpan dalam riwayat audit.
                </p>
            </div>

            @foreach ($allAttendances as $attendance)
                <div id="koreksi-{{ $attendance->id }}"
                    class="border border-gray-200 rounded-lg p-4 space-y-4">

                    <div>
                        <p class="font-semibold text-gray-800">
                            {{ $attendance->employee->user->name ?? $attendance->employee->employee_code }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $attendance->employee->employee_code }}
                        </p>
                    </div>

                    <form action="{{ route('attendance.correct', $attendance) }}"
                        method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jam Masuk
                            </label>
                            <input type="time" name="check_in"
                                value="{{ $attendance->check_in_at?->format('H:i') }}"
                                class="w-full rounded-lg border-gray-300 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jam Pulang
                            </label>
                            <input type="time" name="check_out"
                                value="{{ $attendance->check_out_at?->format('H:i') }}"
                                class="w-full rounded-lg border-gray-300 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Status Kehadiran
                            </label>
                            <select name="status" required
                                class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="present" @selected($attendance->status === 'present')>Hadir</option>
                                <option value="late" @selected($attendance->status === 'late')>Terlambat</option>
                                <option value="permission" @selected($attendance->status === 'permission')>Izin</option>
                                <option value="sick" @selected($attendance->status === 'sick')>Sakit</option>
                                <option value="leave" @selected($attendance->status === 'leave')>Cuti</option>
                                <option value="absent" @selected($attendance->status === 'absent')>Alpa</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Alasan Koreksi
                            </label>
                            <input type="text" name="reason" required maxlength="1000"
                                placeholder="Contoh: Karyawan lupa check-in"
                                class="w-full rounded-lg border-gray-300 text-sm">
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                onclick="return confirm('Simpan koreksi absensi ini?')"
                                class="px-5 py-2.5 rounded-lg bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#49372F]">
                                Simpan Koreksi
                            </button>
                        </div>
                    </form>

                    @if ($attendance->corrected_at)
                        <div class="text-xs text-gray-500 border-t pt-3">
                            Koreksi terakhir oleh
                            <strong>{{ $attendance->correctedBy->name ?? '-' }}</strong>
                            pada
                            {{ $attendance->corrected_at->format('d-m-Y H:i') }}
                            <br>
                            Alasan: {{ $attendance->correction_reason }}
                        </div>
                    @endif

                </div>
            @endforeach

            @if ($allAttendances->isEmpty())
                <p class="text-sm text-gray-500">
                    Belum ada data absensi yang dapat dikoreksi pada tanggal ini.
                </p>
            @endif
        </div>

    </div>
</x-app-layout>
