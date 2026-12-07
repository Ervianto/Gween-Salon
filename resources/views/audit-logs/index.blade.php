
<x-app-layout>
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-[#3B2A23]">
                Audit Log
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Riwayat aktivitas dan perubahan data pada sistem Gween Salon.
            </p>
        </div>

        {{-- RINGKASAN --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-sm text-gray-500">Total Aktivitas</p>
                <h2 class="text-2xl font-bold text-[#3B2A23] mt-2">
                    {{ number_format($auditLogs->total(), 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-sm text-gray-500">Modul Tercatat</p>
                <h2 class="text-2xl font-bold text-[#3B2A23] mt-2">
                    {{ $modules->count() }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <p class="text-sm text-gray-500">Jenis Aktivitas</p>
                <h2 class="text-2xl font-bold text-[#3B2A23] mt-2">
                    {{ $events->count() }}
                </h2>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <form action="{{ route('audit-logs.index') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Pencarian
                    </label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama pengguna atau aktivitas..."
                        class="w-full border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Modul
                    </label>
                    <select name="module"
                        class="w-full border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]">
                        <option value="">Semua Modul</option>
                        @foreach ($modules as $module)
                            <option value="{{ $module }}" @selected(request('module') === $module)>
                                {{ ucwords(str_replace(['-', '_'], ' ', $module)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Aktivitas
                    </label>
                    <select name="event"
                        class="w-full border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]">
                        <option value="">Semua Aktivitas</option>
                        @foreach ($events as $event)
                            <option value="{{ $event }}" @selected(request('event') === $event)>
                                {{ ucfirst($event) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Mulai
                    </label>
                    <input
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="w-full border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Akhir
                    </label>
                    <input
                        type="date"
                        name="date_to"
                        value="{{ request('date_to') }}"
                        class="w-full border-gray-300 rounded-xl focus:ring-[#A88769] focus:border-[#A88769]"
                    >
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 px-5 py-3 bg-[#3B2A23] hover:bg-[#49372F] text-white font-semibold rounded-xl transition">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('audit-logs.index') }}"
                        class="px-5 py-3 bg-[#E8DCCB] hover:bg-[#D8C6B0] text-[#3B2A23] font-semibold rounded-xl transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- TABEL AUDIT LOG --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="p-5 border-b border-gray-100">
                <h2 class="font-bold text-[#3B2A23]">
                    Riwayat Aktivitas
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Aktivitas terbaru ditampilkan terlebih dahulu.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8F5F0] text-[#3B2A23]">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Waktu</th>
                            <th class="px-5 py-4 font-semibold">Pengguna</th>
                            <th class="px-5 py-4 font-semibold">Modul</th>
                            <th class="px-5 py-4 font-semibold">Aktivitas</th>
                            <th class="px-5 py-4 font-semibold">Keterangan</th>
                            <th class="px-5 py-4 font-semibold">Detail</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($auditLogs as $log)
                            <tr class="hover:bg-gray-50 align-top">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-medium text-gray-800">
                                        {{ $log->created_at?->format('d/m/Y') }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $log->created_at?->format('H:i:s') }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-800">
                                        {{ $log->user?->name ?? 'Pengguna tidak tersedia' }}
                                    </p>
                                    @if ($log->user?->username)
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ '@' . $log->user->username }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    {{ ucwords(str_replace(['-', '_'], ' ', $log->module)) }}
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-lg bg-[#F8F5F0] text-[#5B392B] text-xs font-semibold">
                                        {{ ucfirst($log->event) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 min-w-[220px] text-gray-600">
                                    {{ $log->description ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($log->old_values || $log->new_values)
                                        <details class="min-w-[180px]">
                                            <summary class="cursor-pointer text-[#8B684E] font-semibold hover:underline">
                                                Lihat perubahan
                                            </summary>

                                            <div class="mt-3 space-y-3 text-xs">
                                                @if ($log->old_values)
                                                    <div>
                                                        <p class="font-bold text-red-700 mb-1">
                                                            Data Sebelum
                                                        </p>
                                                        <pre class="bg-red-50 rounded-lg p-3 whitespace-pre-wrap break-words">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                    </div>
                                                @endif

                                                @if ($log->new_values)
                                                    <div>
                                                        <p class="font-bold text-green-700 mb-1">
                                                            Data Sesudah
                                                        </p>
                                                        <pre class="bg-green-50 rounded-lg p-3 whitespace-pre-wrap break-words">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                    </div>
                                                @endif
                                            </div>
                                        </details>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <p class="font-semibold text-gray-500">
                                        Belum ada aktivitas yang tercatat.
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        Riwayat akan muncul setelah sistem mulai mencatat aktivitas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="p-5 border-t border-gray-100">
                {{ $auditLogs->links() }}
            </div>
        </div>

    </div>
</x-app-layout>
