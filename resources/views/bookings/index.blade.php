
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Booking & Antrean
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Kelola jadwal kunjungan dan antrean pelanggan Gween Salon
                </p>
            </div>

            <a href="{{ route('bookings.create') }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#3B2A23] transition shadow-sm">
                <span class="text-lg">+</span>
                Tambah Booking
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white rounded-2xl border border-[#EDE5DC] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#8B7769]">Total Kunjungan Hari Ini</p>
                    <div class="w-10 h-10 rounded-xl bg-[#F3EAE0] flex items-center justify-center text-[#49372F]">
                        <span class="text-lg">▤</span>
                    </div>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-[#3B2A23]">
                    {{ $statistics['total'] }}
                </h3>
                <p class="mt-1 text-xs text-[#A18C7D]">Booking dan Walk-In</p>
            </div>

            <div class="bg-white rounded-2xl border border-[#EDE5DC] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#8B7769]">Menunggu</p>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                        <span class="text-lg">◷</span>
                    </div>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-amber-600">
                    {{ $statistics['upcoming'] }}
                </h3>
                <p class="mt-1 text-xs text-[#A18C7D]">Belum mulai dilayani</p>
            </div>

            <div class="bg-white rounded-2xl border border-[#EDE5DC] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#8B7769]">Sedang Dikerjakan</p>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <span class="text-lg">◉</span>
                    </div>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-blue-600">
                    {{ $statistics['in_progress'] }}
                </h3>
                <p class="mt-1 text-xs text-[#A18C7D]">Pelanggan sedang dilayani</p>
            </div>

            <div class="bg-white rounded-2xl border border-[#EDE5DC] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#8B7769]">Selesai</p>
                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                        <span class="text-lg">✓</span>
                    </div>
                </div>
                <h3 class="mt-3 text-3xl font-bold text-green-600">
                    {{ $statistics['completed'] }}
                </h3>
                <p class="mt-1 text-xs text-[#A18C7D]">Pelayanan selesai hari ini</p>
            </div>

        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <div class="bg-white rounded-2xl border border-[#EDE5DC] p-5 shadow-sm">

            <form action="{{ route('bookings.index') }}" method="GET">
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

                    <div class="xl:col-span-2">
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Cari Booking
                        </label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Kode booking, nama, atau nomor HP..."
                            class="w-full rounded-xl border-[#E5D9CE] text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Tanggal
                        </label>
                        <input
                            type="date"
                            name="date"
                            value="{{ request('date') }}"
                            class="w-full rounded-xl border-[#E5D9CE] text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Status
                        </label>
                        <select name="status"
                            class="w-full rounded-xl border-[#E5D9CE] text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                            <option value="">Semua Status</option>
                            <option value="upcoming" @selected(request('status') === 'upcoming')>Menunggu</option>
                            <option value="in_progress" @selected(request('status') === 'in_progress')>Sedang Dikerjakan</option>
                            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                            <option value="no_show" @selected(request('status') === 'no_show')>Tidak Hadir</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#49372F] mb-2">
                            Jenis Kunjungan
                        </label>
                        <select name="booking_type"
                            class="w-full rounded-xl border-[#E5D9CE] text-sm focus:border-[#A88769] focus:ring-[#A88769]">
                            <option value="">Semua Jenis</option>
                            <option value="booking" @selected(request('booking_type') === 'booking')>Booking</option>
                            <option value="walk_in" @selected(request('booking_type') === 'walk_in')>Walk-In</option>
                        </select>
                    </div>

                </div>

                <div class="flex flex-wrap gap-2 mt-4">
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#3B2A23] transition">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('bookings.index') }}"
                        class="px-5 py-2.5 rounded-xl bg-[#F3EAE0] text-[#49372F] text-sm font-semibold hover:bg-[#E8DCCB] transition">
                        Reset
                    </a>
                </div>
            </form>

        </div>

        {{-- TABEL BOOKING --}}
        <div class="bg-white rounded-2xl border border-[#EDE5DC] shadow-sm overflow-hidden">

            <div class="p-5 border-b border-[#EDE5DC] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="font-bold text-[#49372F] text-lg">
                        Daftar Booking & Antrean
                    </h3>
                    <p class="text-xs text-[#9A8778] mt-1">
                        Data kunjungan pelanggan Gween Salon
                    </p>
                </div>

                <span class="text-xs text-[#8B7769]">
                    Total {{ $bookings->total() }} data
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">

                    <thead class="bg-[#FAF7F2] text-[#6E5A4F]">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Antrean</th>
                            <th class="px-5 py-4 font-semibold">Booking</th>
                            <th class="px-5 py-4 font-semibold">Pelanggan</th>
                            <th class="px-5 py-4 font-semibold">Layanan & Stylist</th>
                            <th class="px-5 py-4 font-semibold">Jadwal</th>
                            <th class="px-5 py-4 font-semibold">Total</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F0E9E1]">

                        @forelse ($bookings as $booking)
                            <tr class="hover:bg-[#FCFAF7] transition">

                                <td class="px-5 py-4">
                                    <div class="w-11 h-11 rounded-xl bg-[#49372F] text-white flex items-center justify-center font-bold">
                                        {{ $booking->queue_number ? str_pad($booking->queue_number, 3, '0', STR_PAD_LEFT) : '-' }}
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-[#49372F]">
                                        {{ $booking->booking_code }}
                                    </p>
                                    <span class="inline-flex mt-1 px-2 py-1 rounded-md text-[10px] font-semibold
                                        {{ $booking->booking_type === 'booking' ? 'bg-blue-50 text-blue-700' : 'bg-orange-50 text-orange-700' }}">
                                        {{ $booking->booking_type_label }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-[#49372F]">
                                        {{ $booking->customer?->name ?? $booking->customer_name ?? 'Pelanggan Umum' }}
                                    </p>
                                    <p class="text-xs text-[#9A8778] mt-1">
                                        {{ $booking->customer?->phone ?? $booking->customer_phone ?? 'Tanpa identitas' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="space-y-2 max-w-xs">
                                        @foreach ($booking->items as $item)
                                            <div>
                                                <p class="font-medium text-[#49372F]">
                                                    {{ $item->service_name }}
                                                    <span class="text-xs text-[#9A8778]">×{{ $item->quantity }}</span>
                                                </p>

                                                <p class="text-xs text-[#9A8778] whitespace-normal">
                                                    Stylist:
                                                    {{ $item->employees->map(fn($assignment) => $assignment->employee?->user?->name ?? $assignment->employee?->employee_code)->filter()->implode(', ') ?: '-' }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-[#49372F]">
                                        {{ $booking->booking_date->format('d/m/Y') }}
                                    </p>
                                    <p class="text-xs text-[#9A8778] mt-1">
                                        {{ $booking->start_time ? \Carbon\Carbon::parse($booking->start_time)->format('H:i') : '-' }}
                                        -
                                        {{ $booking->end_time ? \Carbon\Carbon::parse($booking->end_time)->format('H:i') : '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-bold text-[#49372F]">
                                        Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-[#9A8778] mt-1">
                                        DP: Rp {{ number_format((float) $booking->deposit_amount, 0, ',', '.') }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $statusClasses = [
                                            'upcoming' => 'bg-amber-50 text-amber-700',
                                            'in_progress' => 'bg-blue-50 text-blue-700',
                                            'completed' => 'bg-green-50 text-green-700',
                                            'cancelled' => 'bg-red-50 text-red-700',
                                            'no_show' => 'bg-gray-100 text-gray-600',
                                        ];
                                    @endphp

                                    <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $booking->status_label }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('bookings.show', $booking) }}"
                                            class="px-3 py-2 rounded-lg bg-[#F3EAE0] text-[#49372F] text-xs font-semibold hover:bg-[#E8DCCB] transition">
                                            Detail
                                        </a>

                                        @if ($booking->status === 'upcoming' && !$booking->payments->count())
                                            <a href="{{ route('bookings.edit', $booking) }}"
                                                class="px-3 py-2 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100 transition">
                                                Edit
                                            </a>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-16 text-center">
                                    <div class="text-4xl mb-3">▤</div>
                                    <p class="font-semibold text-[#49372F]">
                                        Belum ada data booking
                                    </p>
                                    <p class="text-sm text-[#9A8778] mt-1">
                                        Booking dan Walk-In yang dibuat akan muncul di sini.
                                    </p>
                                    <a href="{{ route('bookings.create') }}"
                                        class="inline-flex mt-4 px-5 py-2.5 rounded-xl bg-[#49372F] text-white text-sm font-semibold hover:bg-[#3B2A23] transition">
                                        Buat Booking Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($bookings->hasPages())
                <div class="p-5 border-t border-[#EDE5DC]">
                    {{ $bookings->links() }}
                </div>
            @endif

        </div>

    </div>
</x-app-layout>
