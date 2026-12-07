
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Riwayat Transaksi
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Kelola dan pantau seluruh transaksi Gween Salon
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-bold text-[#3B2A23]">
                        Daftar Transaksi
                    </h3>
                    <p class="mt-1 text-sm text-[#8A776B]">
                        Menampilkan transaksi terbaru terlebih dahulu.
                    </p>
                </div>

                <a href="{{ route('pos.index') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-[#49372F] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#3B2A23]">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Transaksi Baru
                </a>
            </div>

            {{-- Filter --}}
            <div class="rounded-2xl border border-[#E8DCCB] bg-white p-5 shadow-sm">
                <form action="{{ route('transactions.index') }}" method="GET">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">

                        <div class="lg:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-[#49372F]">
                                Cari Transaksi
                            </label>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Nomor transaksi / nama pelanggan"
                                class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#49372F]">
                                Status
                            </label>
                            <select
                                name="status"
                                class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                                <option value="">Semua Status</option>
                                <option value="paid" @selected(request('status') === 'paid')>
                                    Lunas
                                </option>
                                <option value="pending" @selected(request('status') === 'pending')>
                                    Pending
                                </option>
                                <option value="cancelled" @selected(request('status') === 'cancelled')>
                                    Dibatalkan
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#49372F]">
                                Metode Pembayaran
                            </label>
                            <select
                                name="payment_method"
                                class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                                <option value="">Semua Metode</option>
                                <option value="cash" @selected(request('payment_method') === 'cash')>
                                    Tunai
                                </option>
                                <option value="transfer" @selected(request('payment_method') === 'transfer')>
                                    Transfer
                                </option>
                                <option value="qris" @selected(request('payment_method') === 'qris')>
                                    QRIS
                                </option>
                                <option value="debit" @selected(request('payment_method') === 'debit')>
                                    Debit
                                </option>
                                <option value="credit" @selected(request('payment_method') === 'credit')>
                                    Kredit
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#49372F]">
                                Dari Tanggal
                            </label>
                            <input
                                type="date"
                                name="date_from"
                                value="{{ request('date_from') }}"
                                class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-[#49372F]">
                                Sampai Tanggal
                            </label>
                            <input
                                type="date"
                                name="date_to"
                                value="{{ request('date_to') }}"
                                class="w-full rounded-xl border-[#E8DCCB] text-sm focus:border-[#A88769] focus:ring-[#A88769]"
                            >
                        </div>

                        <div class="flex items-end gap-2 lg:col-span-2">
                            <button
                                type="submit"
                                class="flex-1 rounded-xl bg-[#49372F] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#3B2A23]"
                            >
                                Terapkan Filter
                            </button>

                            <a
                                href="{{ route('transactions.index') }}"
                                class="rounded-xl border border-[#D9C9B8] px-5 py-3 text-sm font-semibold text-[#6E5A4F] transition hover:bg-[#FAF7F2]"
                            >
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Tabel --}}
            <div class="overflow-hidden rounded-2xl border border-[#E8DCCB] bg-white shadow-sm">
                <div class="flex flex-col justify-between gap-2 border-b border-[#E8DCCB] px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="font-bold text-[#3B2A23]">
                            Semua Transaksi
                        </h3>
                        <p class="mt-1 text-xs text-[#8A776B]">
                            Total {{ $transactions->total() }} transaksi ditemukan
                        </p>
                    </div>
                    <span class="text-xs text-[#8A776B]">
                        Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() ?: 1 }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#F0E8DF]">
                        <thead class="bg-[#FAF7F2]">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#806B5D]">
                                    Transaksi
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#806B5D]">
                                    Pelanggan
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#806B5D]">
                                    Pembayaran
                                </th>
                                <th class="px-5 py-4 text-right text-xs font-bold uppercase tracking-wider text-[#806B5D]">
                                    Total
                                </th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-[#806B5D]">
                                    Status
                                </th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase tracking-wider text-[#806B5D]">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#F0E8DF] bg-white">
                            @forelse ($transactions as $transaction)
                                @php
                                    $payment = $transaction->payments->first();

                                    $statusStyles = [
                                        'paid' => 'bg-green-50 text-green-700 ring-green-200',
                                        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                        'cancelled' => 'bg-red-50 text-red-700 ring-red-200',
                                    ];

                                    $statusLabels = [
                                        'paid' => 'Lunas',
                                        'pending' => 'Pending',
                                        'cancelled' => 'Dibatalkan',
                                    ];

                                    $paymentLabels = [
                                        'cash' => 'Tunai',
                                        'transfer' => 'Transfer',
                                        'qris' => 'QRIS',
                                        'debit' => 'Debit',
                                        'credit' => 'Kredit',
                                    ];
                                @endphp

                                <tr class="transition hover:bg-[#FAF7F2]/70">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="text-sm font-bold text-[#49372F]">
                                            {{ $transaction->transaction_number }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#8A776B]">
                                            {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="text-sm font-semibold text-[#49372F]">
                                            {{ $transaction->customer?->name ?? 'Pelanggan Umum' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#8A776B]">
                                            {{ $transaction->booking_id ? 'Transaksi Booking' : 'Walk-in / POS' }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($payment)
                                            <p class="text-sm font-medium text-[#49372F]">
                                                {{ $paymentLabels[$payment->payment_method] ?? ucfirst($payment->payment_method) }}
                                            </p>
                                            <p class="mt-1 text-xs text-[#8A776B]">
                                                {{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}
                                            </p>
                                        @else
                                            <span class="text-sm text-[#A8998D]">Belum dibayar</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <p class="text-sm font-bold text-[#49372F]">
                                            Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                                        </p>
                                        @if ($transaction->booking_dp_amount > 0)
                                            <p class="mt-1 text-xs text-[#8A776B]">
                                                DP Rp{{ number_format($transaction->booking_dp_amount, 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusStyles[$transaction->status] ?? 'bg-gray-50 text-gray-600 ring-gray-200' }}">
                                            {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <a
                                            href="{{ route('transactions.show', $transaction) }}"
                                            class="inline-flex items-center rounded-lg border border-[#D9C9B8] px-3 py-2 text-xs font-semibold text-[#49372F] transition hover:bg-[#FAF7F2]"
                                        >
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-16 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#FAF7F2]">
                                            <svg class="h-7 w-7 text-[#A88769]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6"/>
                                            </svg>
                                        </div>
                                        <h4 class="mt-4 font-bold text-[#49372F]">
                                            Transaksi tidak ditemukan
                                        </h4>
                                        <p class="mt-1 text-sm text-[#8A776B]">
                                            Belum ada transaksi yang sesuai dengan pencarian atau filter.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($transactions->hasPages())
                    <div class="border-t border-[#E8DCCB] px-5 py-4">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
