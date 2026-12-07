<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Karyawan
        </h2>
    </x-slot>

    <div class="py-8 bg-[#F8F5F0] min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            {{-- Sapaan --}}
            <h1 class="text-2xl font-bold text-[#49372F]">
                Halo, {{ auth()->user()->name }}!
            </h1>

            <p class="text-gray-500 mt-1 mb-8">
                Selamat bekerja di Gween Salon.
            </p>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <div class="bg-white rounded-xl p-6 shadow-sm border border-[#EDE5DC]">
                    <p class="text-gray-500 text-sm">Jadwal Hari Ini</p>

                    @if ($todaySchedule && $todaySchedule->workShift)
                        <h3 class="text-xl font-bold text-[#49372F] mt-3">
                            {{ $todaySchedule->workShift->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ \Carbon\Carbon::parse($todaySchedule->workShift->start_time)->format('H:i') }}
                            –
                            {{ \Carbon\Carbon::parse($todaySchedule->workShift->end_time)->format('H:i') }}
                        </p>
                    @else
                        <h3 class="text-xl font-bold text-gray-400 mt-3">
                            Belum dijadwalkan
                        </h3>
                    @endif
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-[#EDE5DC]">
                    <p class="text-gray-500 text-sm">Pelanggan Ditangani</p>
                    <h3 class="text-2xl font-bold text-[#49372F] mt-3">
                        {{ $todayCustomers }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Booking hari ini
                    </p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-[#EDE5DC]">
                    <p class="text-gray-500 text-sm">Layanan Selesai</p>
                    <h3 class="text-2xl font-bold text-[#49372F] mt-3">
                        {{ $completedServices }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Transaksi lunas hari ini
                    </p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-sm border border-[#EDE5DC]">
                    <p class="text-gray-500 text-sm">Komisi Hari Ini</p>
                    <h3 class="text-2xl font-bold text-[#49372F] mt-3">
                        Rp {{ number_format($todayCommission, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Dari transaksi yang dibayar
                    </p>
                </div>

            </div>

            {{-- Komisi belum dibayar --}}
            <div class="bg-white rounded-xl p-6 shadow-sm border border-[#EDE5DC] mt-6">
                <p class="text-gray-500 text-sm">
                    Total Komisi Belum Dibayarkan
                </p>

                <h3 class="text-2xl font-bold text-[#49372F] mt-2">
                    Rp {{ number_format($unpaidCommission, 0, ',', '.') }}
                </h3>
            </div>

            {{-- Daftar layanan hari ini --}}
            <div class="bg-white rounded-xl shadow-sm border border-[#EDE5DC] mt-6 overflow-hidden">

                <div class="p-6 border-b border-[#EDE5DC]">
                    <h3 class="text-lg font-bold text-[#49372F]">
                        Daftar Layanan Hari Ini
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Layanan yang ditugaskan kepada Anda.
                    </p>
                </div>

                @if ($assignedBookingItems->isEmpty())

                    <div class="p-8 text-center text-gray-400">
                        Belum ada layanan yang ditugaskan hari ini.
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-[#F8F5F0] text-[#49372F]">
                                <tr>
                                    <th class="px-6 py-4 font-semibold">Pelanggan</th>
                                    <th class="px-6 py-4 font-semibold">Layanan</th>
                                    <th class="px-6 py-4 font-semibold">Waktu</th>
                                    <th class="px-6 py-4 font-semibold">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#EDE5DC]">

                                @foreach ($assignedBookingItems as $assignment)

                                    @php
                                        $booking = $assignment->bookingItem?->booking;
                                        $bookingItem = $assignment->bookingItem;
                                    @endphp

                                    @if ($booking && $bookingItem)

                                        <tr>
                                            <td class="px-6 py-4 text-gray-700">
                                                {{ $booking->customer_name ?: 'Pelanggan umum' }}
                                            </td>

                                            <td class="px-6 py-4 text-gray-700">
                                                {{ $bookingItem->service_name }}
                                            </td>

                                            <td class="px-6 py-4 text-gray-700">
                                                {{ $booking->start_time
                                                    ? \Carbon\Carbon::parse($booking->start_time)->format('H:i')
                                                    : '-' }}
                                            </td>

                                            <td class="px-6 py-4">
                                                @if ($booking->status === 'completed')
                                                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                        Selesai
                                                    </span>
                                                @elseif ($booking->status === 'in_progress')
                                                    <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                                        Sedang Dikerjakan
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                                                        Menunggu
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>

                                    @endif

                                @endforeach

                            </tbody>
                        </table>
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>