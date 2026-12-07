
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Owner
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#F8F5F0] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Sambutan --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-[#49372F]">
                    Selamat Datang di Gween Salon
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan operasional salon hari ini.
                </p>
                <p class="mt-2 text-xs text-gray-400">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                @foreach ([
                    [
                        'label' => 'Omzet Hari Ini',
                        'value' => 'Rp ' . number_format($todayRevenue, 0, ',', '.'),
                        'description' => 'Penjualan transaksi lunas'
                    ],
                    [
                        'label' => 'Total Transaksi',
                        'value' => number_format($todayTransactions, 0, ',', '.'),
                        'description' => 'Transaksi lunas hari ini'
                    ],
                    [
                        'label' => 'Total Pelanggan',
                        'value' => number_format($totalCustomers, 0, ',', '.'),
                        'description' => 'Pelanggan terdaftar'
                    ],
                    [
                        'label' => 'Karyawan Aktif',
                        'value' => number_format($activeEmployees, 0, ',', '.'),
                        'description' => 'Karyawan berstatus aktif'
                    ]
                ] as $item)

                    <div class="rounded-xl border border-[#EDE5DC] bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">
                            {{ $item['label'] }}
                        </p>

                        <h3 class="mt-3 text-2xl font-bold text-[#49372F]">
                            {{ $item['value'] }}
                        </h3>

                        <p class="mt-2 text-xs text-gray-400">
                            {{ $item['description'] }}
                        </p>
                    </div>

                @endforeach

            </div>

            {{-- Grafik Omzet --}}
            <div class="mt-8 rounded-xl border border-[#EDE5DC] bg-white p-6 shadow-sm">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-[#49372F]">
                        Grafik Omzet
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Perkembangan omzet selama 7 hari terakhir.
                    </p>
                </div>

                <div class="flex h-64 items-end justify-around gap-3 border-b border-gray-200 pb-2">

                    @foreach ($revenueChart as $day)

                        @php
                            $height = $maxRevenue > 0
                                ? ($day['omzet'] / $maxRevenue) * 100
                                : 0;
                        @endphp

                        <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end">

                            <span class="mb-2 text-center text-[10px] font-medium text-gray-500 sm:text-xs">
                                {{ number_format($day['omzet'] / 1000, 0, ',', '.') }}k
                            </span>

                            <div
                                class="w-full max-w-12 rounded-t-lg bg-[#8B6B57] transition-all"
                                style="height: {{ $height > 0 ? max($height, 2) : 0 }}%;"
                                title="Rp {{ number_format($day['omzet'], 0, ',', '.') }}">
                            </div>

                            <span class="mt-2 text-xs text-gray-500">
                                {{ $day['label'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

                <p class="mt-4 text-xs text-gray-400">
                    * Omzet dihitung dari transaksi berstatus lunas.
                </p>

            </div>

            {{-- Aktivitas Terbaru --}}
            <div class="mt-8 overflow-hidden rounded-xl border border-[#EDE5DC] bg-white shadow-sm">

                <div class="border-b border-[#EDE5DC] p-6">
                    <h3 class="text-lg font-bold text-[#49372F]">
                        Aktivitas Transaksi Terbaru
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Lima transaksi lunas terakhir.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#F8F5F0] text-xs uppercase text-gray-500">
                            <tr>
                                <th class="whitespace-nowrap px-5 py-4">No. Transaksi</th>
                                <th class="whitespace-nowrap px-5 py-4">Pelanggan</th>
                                <th class="whitespace-nowrap px-5 py-4">Kasir</th>
                                <th class="whitespace-nowrap px-5 py-4">Tanggal</th>
                                <th class="whitespace-nowrap px-5 py-4 text-right">Total</th>
                                <th class="whitespace-nowrap px-5 py-4 text-center">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE5DC]">

                            @forelse ($recentTransactions as $transaction)

                                <tr class="hover:bg-[#FAF6F2]">

                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-[#49372F]">
                                        {{ $transaction->transaction_number }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $transaction->customer_name ?: 'Pelanggan umum' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $transaction->creator?->name ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $transaction->transaction_date?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-[#49372F]">
                                        Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Lunas
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                                        Belum ada transaksi lunas.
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
