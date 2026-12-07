<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-[#3B2A23]">
                    Riwayat Koreksi Absensi
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Riwayat perubahan dan pencatatan absensi oleh Owner.
                </p>
            </div>

            <a href="{{ route('attendance.admin.index') }}"
            class="inline-flex items-center justify-center gap-2 px-4 py-2
                    rounded-lg border border-[#3B2A23] text-[#3B2A23]
                    text-sm font-semibold hover:bg-[#F8F5F0] transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 19l-7-7 7-7"/>
                </svg>

                Kembali ke Monitoring
            </a>

        </div>

        {{-- FILTER --}}
        <div class="bg-white rounded-xl shadow-sm border p-5">
            <form method="GET" action="{{ route('attendance.audits.index') }}"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Mulai</label>
                    <input type="date" name="date_from"
                           value="{{ $dateFrom }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Akhir</label>
                    <input type="date" name="date_to"
                           value="{{ $dateTo }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Karyawan</label>
                    <select name="employee_id"
                            class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">Semua Karyawan</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                @selected((string) $employeeId === (string) $employee->id)>
                                {{ $employee->employee_code }} - {{ $employee->user->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-[#3B2A23] text-white text-sm font-semibold hover:bg-[#5B392B]">
                        Filter
                    </button>

                    <a href="{{ route('attendance.audits.index') }}"
                       class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm hover:bg-gray-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- TABEL RIWAYAT --}}
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

            <div class="p-5 border-b">
                <h2 class="font-semibold text-[#3B2A23]">
                    Daftar Riwayat Perubahan
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Total {{ $audits->total() }} riwayat ditemukan.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-[#F8F5F0] text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">Waktu</th>
                            <th class="px-4 py-3 text-left">Karyawan</th>
                            <th class="px-4 py-3 text-left">Tindakan</th>
                            <th class="px-4 py-3 text-left">Dilakukan Oleh</th>
                            <th class="px-4 py-3 text-left">Alasan</th>
                            <th class="px-4 py-3 text-center">Detail</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($audits as $audit)
                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $audit->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="font-semibold">
                                        {{ $audit->attendance->employee->user->name ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $audit->attendance->employee->employee_code ?? '-' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    @if ($audit->action === 'owner_correction')
                                        <span class="px-2 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                            Koreksi Absensi
                                        </span>
                                    @elseif ($audit->action === 'owner_create_attendance')
                                        <span class="px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                            Pencatatan Manual
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-700 text-xs">
                                            {{ $audit->action }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    {{ $audit->changedBy->name ?? 'Pengguna tidak tersedia' }}
                                </td>

                                <td class="px-4 py-3 min-w-[200px]">
                                    {{ $audit->reason }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <button type="button"
                                            onclick="document.getElementById('audit-{{ $audit->id }}').classList.toggle('hidden')"
                                            class="text-[#5B392B] font-semibold hover:underline">
                                        Lihat Detail
                                    </button>
                                </td>
                            </tr>

                            {{-- DETAIL SEBELUM DAN SESUDAH --}}
                            <tr id="audit-{{ $audit->id }}" class="hidden bg-[#FCFAF7]">
                                <td colspan="6" class="p-5">

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                        <div class="border rounded-lg p-4 bg-white">
                                            <h3 class="font-semibold text-gray-700 mb-3">
                                                Data Sebelum Perubahan
                                            </h3>

                                            @if ($audit->old_values)
                                                <p class="text-sm">
                                                    Check-in:
                                                    <strong>{{ $audit->old_values['check_in_at'] ?? '-' }}</strong>
                                                </p>
                                                <p class="text-sm mt-2">
                                                    Check-out:
                                                    <strong>{{ $audit->old_values['check_out_at'] ?? '-' }}</strong>
                                                </p>
                                                <p class="text-sm mt-2">
                                                    Status:
                                                    <strong>{{ $audit->old_values['status'] ?? '-' }}</strong>
                                                </p>
                                            @else
                                                <p class="text-sm text-gray-500">
                                                    Belum ada data sebelumnya.
                                                </p>
                                            @endif
                                        </div>

                                        <div class="border rounded-lg p-4 bg-white">
                                            <h3 class="font-semibold text-gray-700 mb-3">
                                                Data Sesudah Perubahan
                                            </h3>

                                            <p class="text-sm">
                                                Check-in:
                                                <strong>{{ $audit->new_values['check_in_at'] ?? '-' }}</strong>
                                            </p>
                                            <p class="text-sm mt-2">
                                                Check-out:
                                                <strong>{{ $audit->new_values['check_out_at'] ?? '-' }}</strong>
                                            </p>
                                            <p class="text-sm mt-2">
                                                Status:
                                                <strong>{{ $audit->new_values['status'] ?? '-' }}</strong>
                                            </p>
                                        </div>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                    Belum ada riwayat perubahan absensi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t">
                {{ $audits->links() }}
            </div>

        </div>

    </div>
</x-app-layout>