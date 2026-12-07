
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Kasir
        </h2>
    </x-slot>

    <div class="py-8 bg-[#F8F5F0] min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            <h1 class="text-2xl font-bold text-[#49372F]">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>

            <p class="text-gray-500 mt-1 mb-8">
                Kelola transaksi dan booking pelanggan.
            </p>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                @foreach ([
                    ['Booking Hari Ini', $todayBookings],
                    ['Transaksi Hari Ini', $todayTransactions],
                    ['Antrean Aktif', $activeQueues],
                    ['Penjualan Hari Ini', 'Rp ' . number_format($todayRevenue, 0, ',', '.')],
                ] as $item)

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-[#EDE5DC]">
                        <p class="text-gray-500 text-sm">{{ $item[0] }}</p>
                        <h3 class="text-2xl font-bold text-[#49372F] mt-3">
                            {{ $item[1] }}
                        </h3>
                    </div>

                @endforeach

            </div>

            {{-- Akses cepat --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-7">

                <a href="{{ route('pos.index') }}"
                   class="bg-[#49372F] hover:bg-[#3B2A23] text-white rounded-xl p-6 shadow-sm transition">
                    <h3 class="text-lg font-bold">Buka POS</h3>
                    <p class="text-sm text-white/80 mt-1">
                        Proses pembayaran transaksi pelanggan.
                    </p>
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="bg-white hover:bg-[#F3ECE5] text-[#49372F] rounded-xl p-6 shadow-sm border border-[#EDE5DC] transition">
                    <h3 class="text-lg font-bold">Kelola Booking</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Lihat dan kelola booking serta antrean pelanggan.
                    </p>
                </a>

            </div>

            {{-- Ringkasan pembayaran --}}
            <div class="bg-white rounded-xl p-6 shadow-sm border border-[#EDE5DC] mt-7">

                <h3 class="text-lg font-bold text-[#49372F] mb-5">
                    Ringkasan Metode Pembayaran Hari Ini
                </h3>

                @php
                    $methods = [
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer',
                        'qris' => 'QRIS',
                        'debit' => 'Debit',
                        'credit' => 'Kredit',
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach ($methods as $key => $label)
                        <div class="rounded-lg bg-[#F8F5F0] p-4">
                            <p class="text-sm text-gray-500">{{ $label }}</p>
                            <p class="text-lg font-bold text-[#49372F] mt-2">
                                Rp {{ number_format((float) ($paymentSummary[$key] ?? 0), 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>

            </div>

            {{-- Transaksi terbaru --}}
            <div class="bg-white rounded-xl shadow-sm border border-[#EDE5DC] mt-7 overflow-hidden">

                <div class="p-6 border-b border-[#EDE5DC]">
                    <h3 class="text-lg font-bold text-[#49372F]">
                        Lima Transaksi Terakhir
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Transaksi yang diproses oleh akun Anda.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-[#F8F5F0] text-gray-600">
                            <tr>
                                <th class="text-left px-6 py-4">No. Transaksi</th>
                                <th class="text-left px-6 py-4">Pelanggan</th>
                                <th class="text-left px-6 py-4">Tanggal</th>
                                <th class="text-left px-6 py-4">Pembayaran</th>
                                <th class="text-right px-6 py-4">Total</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($recentTransactions as $transaction)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-[#49372F]">
                                        {{ $transaction->transaction_number }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $transaction->customer_name ?: 'Pelanggan umum' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $transaction->transaction_date?->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ [
                                            'cash' => 'Tunai',
                                            'transfer' => 'Transfer',
                                            'qris' => 'QRIS',
                                            'debit' => 'Debit',
                                            'credit' => 'Kredit',
                                        ][$transaction->latestPayment?->payment_method] ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-right font-semibold text-[#49372F]">
                                        Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
