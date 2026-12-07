
<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Pengaturan Jadwal Shift
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Atur jadwal kerja karyawan Gween Salon.
                </p>
            </div>
        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INFORMASI SHIFT --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="text-sm text-gray-500">Shift 1</div>
                <div class="text-2xl font-bold text-[#3B2A23] mt-2">
                    09.00 – 14.30
                </div>
                <div class="text-xs text-gray-400 mt-1">
                    Jam kerja Shift 1
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <div class="text-sm text-gray-500">Shift 2</div>
                <div class="text-2xl font-bold text-[#3B2A23] mt-2">
                    14.30 – 20.00
                </div>
                <div class="text-xs text-gray-400 mt-1">
                    Jam kerja Shift 2
                </div>
            </div>

        </div>

        {{-- FORM FILTER TANGGAL --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <form method="GET"
                  action="{{ route('attendance.schedules.index') }}"
                  class="flex flex-col sm:flex-row sm:items-end gap-3">

                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tampilkan jadwal tanggal
                    </label>

                    <input type="date"
                           name="date"
                           value="{{ $date }}"
                           class="w-full rounded-lg border-gray-300 focus:border-[#5B392B] focus:ring-[#5B392B]">
                </div>

                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#3B2A23] text-white hover:bg-[#49372F]">
                    Tampilkan
                </button>
            </form>
        </div>

        {{-- FORM TAMBAH JADWAL --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">

            <div>
                <h2 class="text-lg font-bold text-[#3B2A23]">
                    Tambah / Ubah Jadwal Karyawan
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Setiap karyawan hanya dapat memiliki satu shift dalam satu tanggal.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('attendance.schedules.store') }}"
                  class="grid grid-cols-1 md:grid-cols-2 gap-4">

                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Karyawan
                    </label>

                    <select name="employee_id"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-[#5B392B] focus:ring-[#5B392B]">

                        <option value="">Pilih karyawan</option>

                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected(old('employee_id') == $employee->id)>
                                {{ $employee->user->name ?? $employee->employee_code }}
                                ({{ $employee->employee_code }})
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Shift
                    </label>

                    <select name="work_shift_id"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-[#5B392B] focus:ring-[#5B392B]">

                        <option value="">Pilih shift</option>

                        @foreach($shifts as $shift)
                            <option value="{{ $shift->id }}"
                                @selected(old('work_shift_id') == $shift->id)>
                                {{ $shift->name }}
                                ({{ substr($shift->start_time, 0, 5) }} –
                                {{ substr($shift->end_time, 0, 5) }})
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal kerja
                    </label>

                    <input type="date"
                           name="schedule_date"
                           value="{{ old('schedule_date', $date) }}"
                           required
                           class="w-full rounded-lg border-gray-300 focus:border-[#5B392B] focus:ring-[#5B392B]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan (Opsional)
                    </label>

                    <input type="text"
                           name="notes"
                           value="{{ old('notes') }}"
                           placeholder="Contoh: Jadwal khusus"
                           class="w-full rounded-lg border-gray-300 focus:border-[#5B392B] focus:ring-[#5B392B]">
                </div>

                <div class="md:col-span-2 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-[#3B2A23] text-white hover:bg-[#49372F]">
                        Simpan Jadwal
                    </button>
                </div>

            </form>
        </div>

        {{-- DAFTAR JADWAL --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            <div class="p-5 border-b border-gray-200">
                <h2 class="text-lg font-bold text-[#3B2A23]">
                    Jadwal Karyawan
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-[#F8F5F0]">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                No.
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                Karyawan
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                Shift
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                Jam Kerja
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                Catatan
                            </th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">

                        @forelse($schedules as $schedule)
                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">
                                        {{ $schedule->employee->user->name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $schedule->employee->employee_code ?? '-' }}
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $schedule->work_shift_id == 1
                                            ? 'bg-blue-100 text-blue-700'
                                            : 'bg-amber-100 text-amber-700' }}">
                                        {{ $schedule->workShift->name ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-700">
                                    {{ substr($schedule->workShift->start_time ?? '', 0, 5) }}
                                    –
                                    {{ substr($schedule->workShift->end_time ?? '', 0, 5) }}
                                </td>

                                <td class="px-5 py-4 text-sm text-gray-600">
                                    {{ $schedule->notes ?: '-' }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <form method="POST"
                                          action="{{ route('attendance.schedules.destroy', $schedule) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Hapus
                                        </button>

                                    </form>
                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="6"
                                    class="px-5 py-10 text-center text-sm text-gray-400">
                                    Belum ada jadwal shift untuk tanggal ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="px-5 py-3 bg-gray-50 text-xs text-gray-500">
                Total karyawan terjadwal: {{ $schedules->count() }}
            </div>

        </div>

    </div>
</x-app-layout>
