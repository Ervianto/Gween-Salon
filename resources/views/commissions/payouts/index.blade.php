
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-[#3B2A23]">
                    Riwayat Pembayaran Komisi
                </h2>
                <p class="mt-1 text-sm text-[#6E5A4F]">
                    Daftar pembayaran komisi seluruh stylist Gween Salon
                </p>
            </div>

            <a href="{{ route('commissions.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-[#E8DDD5] bg-white px-4 py-2.5 text-sm font-semibold text-[#6E5A4F] hover:bg-[#FAF7F4]">
                Kembali ke Manajemen Komisi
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

            {{-- RINGKASAN --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-2xl border border-[#E8DDD5] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#8B7568]">
                        Total Riwayat Pembayaran
                    </p>
                    <p class="mt-2 text-2xl font-bold text-[#3B2A23]">
                        {{ $payouts->total() }}
                    </p>
                    <p class="mt-1 text-xs text-[#8B7568]">
                        Jumlah transaksi pembayaran
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E8DDD5] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#8B7568]">
                        Total Pembayaran Halaman Ini
                    </p>
                    <p class="mt-2 text-2xl font-bold text-[#3B2A23]">
                        Rp {{ number_format((float) $payouts->sum('total_amount'), 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-[#8B7568]">
                        Akumulasi pembayaran pada halaman yang ditampilkan
                    </p>
                </div>
            </div>

            {{-- TABEL RIWAYAT --}}
            <div class="overflow-hidden rounded-2xl border border-[#E8DDD5] bg-white shadow-sm">

                <div class="border-b border-[#E8DDD5] px-6 py-5">
                    <h3 class="text-lg font-bold text-[#3B2A23]">
                        Daftar Pembayaran
                    </h3>
                    <p class="mt-1 text-sm text-[#8B7568]">
                        Klik nomor pembayaran untuk melihat detailnya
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
                                    Nomor Pembayaran
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Stylist
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Tanggal Pembayaran
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Metode
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Total Dibayar
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-[#6E5A4F]">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E8DDD5] bg-white">

                            @forelse ($payouts as $index => $payout)
                                <tr class="hover:bg-[#FAF7F4]">

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-[#6E5A4F]">
                                        {{ $payouts->firstItem() + $index }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <a href="{{ route('commissions.payouts.show', $payout) }}"
                                            class="text-sm font-bold text-[#8B5E46] hover:text-[#3B2A23] hover:underline">
                                            {{ $payout->payout_number }}
                                        </a>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <p class="text-sm font-semibold text-[#3B2A23]">
                                            {{ $payout->employee?->user?->name ?? '-' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#8B7568]">
                                            {{ $payout->employee?->employee_code ?? '-' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-[#6E5A4F]">
                                        {{ $payout->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full bg-[#F0E8E2] px-3 py-1 text-xs font-semibold uppercase text-[#6E4B3A]">
                                            {{ $payout->payment_method }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-bold text-[#3B2A23]">
                                        Rp {{ number_format((float) $payout->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <a href="{{ route('commissions.payouts.show', $payout) }}"
                                            class="inline-flex items-center rounded-lg bg-[#6E4B3A] px-3 py-2 text-xs font-semibold text-white hover:bg-[#3B2A23]">
                                            Detail
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <p class="font-semibold text-[#6E5A4F]">
                                            Belum Ada Riwayat Pembayaran
                                        </p>
                                        <p class="mt-1 text-sm text-[#8B7568]">
                                            Pembayaran komisi stylist yang sudah diproses akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if ($payouts->hasPages())
                    <div class="border-t border-[#E8DDD5] px-6 py-4">
                        {{ $payouts->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
