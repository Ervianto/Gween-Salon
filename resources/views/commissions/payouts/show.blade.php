
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Detail Pembayaran Komisi
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Informasi lengkap pembayaran komisi stylist
                </p>
            </div>

            <a href="{{ route('commissions.payouts') }}"
                class="inline-flex items-center justify-center rounded-xl border border-[#E8DDD5] bg-white px-4 py-2.5 text-sm font-semibold text-[#6E5A4F] hover:bg-[#FAF7F4]">
                Kembali ke Riwayat
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- INFORMASI PEMBAYARAN --}}
            <div class="rounded-2xl border border-[#E8DDD5] bg-white p-6 shadow-sm">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                    <div>
                        <p class="text-sm text-[#8B7568]">
                            Nomor Pembayaran
                        </p>

                        <h3 class="mt-1 text-xl font-bold text-[#3B2A23]">
                            {{ $payout->payout_number }}
                        </h3>

                        <p class="mt-2 text-sm text-[#8B7568]">
                            Dibayarkan pada
                            {{ $payout->paid_at?->format('d/m/Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full bg-green-100 px-4 py-2 text-sm font-semibold text-green-700">
                        Sudah Dibayar
                    </span>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <div class="rounded-xl bg-[#FAF7F4] p-4">
                        <p class="text-xs text-[#8B7568]">Stylist</p>
                        <p class="mt-2 font-bold text-[#3B2A23]">
                            {{ $payout->employee?->user?->name ?? '-' }}
                        </p>
                        <p class="mt-1 text-xs text-[#8B7568]">
                            {{ $payout->employee?->employee_code ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FAF7F4] p-4">
                        <p class="text-xs text-[#8B7568]">Total Dibayarkan</p>
                        <p class="mt-2 text-lg font-bold text-[#3B2A23]">
                            Rp {{ number_format((float) $payout->total_amount, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FAF7F4] p-4">
                        <p class="text-xs text-[#8B7568]">Metode Pembayaran</p>
                        <p class="mt-2 font-bold text-[#3B2A23] uppercase">
                            {{ $payout->payment_method }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#FAF7F4] p-4">
                        <p class="text-xs text-[#8B7568]">Diproses Oleh</p>
                        <p class="mt-2 font-bold text-[#3B2A23]">
                            {{ $payout->processor?->name ?? '-' }}
                        </p>
                    </div>

                </div>

                @if ($payout->notes)
                    <div class="mt-5 rounded-xl border border-[#E8DDD5] p-4">
                        <p class="text-xs font-semibold text-[#8B7568]">
                            Catatan
                        </p>
                        <p class="mt-2 text-sm text-[#3B2A23]">
                            {{ $payout->notes }}
                        </p>
                    </div>
                @endif
            </div>

            {{-- RINCIAN KOMISI --}}
            <div class="overflow-hidden rounded-2xl border border-[#E8DDD5] bg-white shadow-sm">
                <div class="border-b border-[#E8DDD5] px-6 py-5">
                    <h3 class="text-lg font-bold text-[#3B2A23]">
                        Rincian Komisi yang Dibayarkan
                    </h3>
                    <p class="mt-1 text-sm text-[#8B7568]">
                        Daftar transaksi dan layanan yang masuk dalam pembayaran ini
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E8DDD5]">
                        <thead class="bg-[#FAF7F4]">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    No.
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Transaksi
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Layanan
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Dasar Komisi
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Persentase
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Komisi Dibayar
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E8DDD5] bg-white">
                            @forelse ($payout->items as $index => $item)
                                @php
                                    $commission = $item->commission;
                                @endphp

                                <tr class="hover:bg-[#FAF7F4]">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-[#6E5A4F]">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-[#3B2A23]">
                                        {{ $commission?->transaction?->transaction_number ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-[#3B2A23]">
                                        {{ $commission?->transactionItem?->item_name ?? $commission?->transactionItem?->name ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-[#6E5A4F]">
                                        Rp {{ number_format((float) ($commission?->commission_base ?? 0), 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-[#6E5A4F]">
                                        {{ number_format((float) ($commission?->commission_rate ?? 0), 2, ',', '.') }}%
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-bold text-[#3B2A23]">
                                        Rp {{ number_format((float) $item->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-[#8B7568]">
                                        Belum ada rincian pembayaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot class="bg-[#FAF7F4]">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-right text-sm font-bold text-[#3B2A23]">
                                    TOTAL PEMBAYARAN
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-base font-bold text-[#3B2A23]">
                                    Rp {{ number_format((float) $payout->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
