
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-[#3B2A23]">
                Detail Transaksi
            </h2>
            <p class="mt-1 text-sm text-[#6E5A4F]">
                Informasi lengkap transaksi Gween Salon
            </p>
        </div>
    </x-slot>

    @php
        $paymentLabels = [
            'cash' => 'Tunai',
            'transfer' => 'Transfer',
            'qris' => 'QRIS',
            'debit' => 'Debit',
            'credit' => 'Kredit',
        ];

        $statusLabels = [
            'paid' => 'Lunas',
            'pending' => 'Pending',
            'cancelled' => 'Dibatalkan',
        ];

        $statusStyles = [
            'paid' => 'bg-green-50 text-green-700 ring-green-200',
            'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
            'cancelled' => 'bg-red-50 text-red-700 ring-red-200',
        ];

        $payment = $transaction->payments->first();

        // Identitas pelanggan menggunakan snapshot transaksi
        $customerName = $transaction->customer_name
            ?: $transaction->customer?->name
            ?: 'Pelanggan Umum';

        $customerPhone = $transaction->customer_phone
            ?: $transaction->customer?->phone;

        // Mengambil uang diterima dan kembalian dari catatan pembayaran tunai
        $cashReceived = null;
        $cashChange = null;

        foreach ($transaction->payments as $transactionPayment) {
            if ($transactionPayment->payment_method === 'cash' && $transactionPayment->notes) {
                if (preg_match('/Uang diterima:\s*([\d.]+)/', $transactionPayment->notes, $receivedMatch)) {
                    $cashReceived = (float) $receivedMatch[1];
                }

                if (preg_match('/Kembalian:\s*([\d.]+)/', $transactionPayment->notes, $changeMatch)) {
                    $cashChange = (float) $changeMatch[1];
                }
            }
        }
    @endphp

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Action --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('transactions.index') }}"
                   class="inline-flex items-center rounded-xl border border-[#D9C9B8] bg-white px-4 py-2.5 text-sm font-semibold text-[#49372F] hover:bg-[#FAF7F2]">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>

                <a href="{{ route('transactions.receipt', ['transaction' => $transaction->id, 'paper' => 58]) }}"
                   target="_blank"
                   class="inline-flex items-center rounded-xl border border-[#D9C9B8] bg-white px-4 py-2.5 text-sm font-semibold text-[#49372F] hover:bg-[#FAF7F2]">
                    Struk 58 mm
                </a>

                <a href="{{ route('transactions.receipt', ['transaction' => $transaction->id, 'paper' => 80]) }}"
                   target="_blank"
                   class="inline-flex items-center rounded-xl bg-[#49372F] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#3B2A23]">
                    Cetak Struk 80 mm
                </a>
            </div>

            {{-- Transaction Information --}}
            <div class="rounded-2xl border border-[#E8DCCB] bg-white p-6 shadow-sm">
                <div class="flex flex-col justify-between gap-4 border-b border-[#F0E8DF] pb-5 sm:flex-row sm:items-start">
                    <div>
                        <h3 class="text-xl font-bold text-[#3B2A23]">
                            {{ $transaction->transaction_number }}
                        </h3>

                        <p class="mt-2 text-sm text-[#8A776B]">
                            {{ $transaction->transaction_date->format('d F Y, H:i') }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit rounded-full px-4 py-2 text-xs font-bold ring-1 ring-inset {{ $statusStyles[$transaction->status] ?? 'bg-gray-50 text-gray-600 ring-gray-200' }}">
                        {{ $statusLabels[$transaction->status] ?? ucfirst($transaction->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-6 pt-5 sm:grid-cols-3">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-[#A18C7C]">
                            Pelanggan
                        </p>

                        <p class="mt-2 font-semibold text-[#49372F]">
                            {{ $customerName }}
                        </p>

                        @if ($customerPhone)
                            <p class="mt-1 text-sm text-[#6E5A4F]">
                                {{ $customerPhone }}
                            </p>
                        @endif

                        <p class="mt-1 text-xs text-[#8A776B]">
                            {{ $transaction->booking_id ? 'Melalui Booking' : 'Transaksi POS' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-[#A18C7C]">
                            Kasir
                        </p>
                        <p class="mt-2 font-semibold text-[#49372F]">
                            {{ $transaction->creator?->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-[#A18C7C]">
                            Metode Pembayaran
                        </p>
                        <p class="mt-2 font-semibold text-[#49372F]">
                            {{ $paymentLabels[$payment?->payment_method ?? ''] ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item Transaction --}}
            <div class="overflow-hidden rounded-2xl border border-[#E8DCCB] bg-white shadow-sm">
                <div class="border-b border-[#E8DCCB] px-6 py-5">
                    <h3 class="font-bold text-[#3B2A23]">
                        Rincian Item Transaksi
                    </h3>
                    <p class="mt-1 text-xs text-[#8A776B]">
                        Daftar layanan dan produk yang dibeli
                    </p>
                </div>

                <div class="divide-y divide-[#F0E8DF]">
                    @foreach ($transaction->items as $item)
                        <div class="p-6">
                            <div class="flex flex-col justify-between gap-3 sm:flex-row">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-md px-2 py-1 text-[10px] font-bold uppercase tracking-wider {{ $item->item_type === 'service' ? 'bg-[#F1E8DF] text-[#755943]' : 'bg-[#EAF1E9] text-[#557452]' }}">
                                            {{ $item->item_type === 'service' ? 'Layanan' : 'Produk' }}
                                        </span>

                                        <span class="font-bold text-[#49372F]">
                                            {{ $item->item_name }}
                                        </span>
                                    </div>

                                    @if ($item->item_type === 'service')
                                        <div class="mt-3 space-y-1 text-xs text-[#8A776B]">
                                            <p>
                                                Harga:
                                                {{ ucfirst($item->price_tier ?? '-') }}
                                            </p>

                                            @if ($item->hair_length && $item->hair_length !== 'none')
                                                <p>
                                                    Panjang rambut:
                                                    {{ ucfirst($item->hair_length) }}
                                                </p>
                                            @endif

                                            @if ($item->duration_minutes)
                                                <p>
                                                    Durasi:
                                                    {{ $item->duration_minutes }} menit
                                                </p>
                                            @endif

                                            <div class="pt-2">
                                                <p class="mb-2 font-semibold text-[#49372F]">
                                                    Stylist / Therapist:
                                                </p>

                                                @forelse ($item->employees as $assignedEmployee)
                                                    <span class="mr-1 mb-1 inline-flex rounded-lg bg-[#FAF7F2] px-3 py-1.5 font-medium text-[#6E5A4F]">
                                                        {{ $assignedEmployee->employee?->user?->name ?? $assignedEmployee->employee?->employee_code ?? '-' }}
                                                    </span>
                                                @empty
                                                    <span>-</span>
                                                @endforelse
                                            </div>
                                        </div>
                                    @else
                                        <p class="mt-2 text-xs text-[#8A776B]">
                                            Satuan: {{ $item->unit ?? 'pcs' }}
                                        </p>
                                    @endif
                                </div>

                                <div class="text-left sm:min-w-40 sm:text-right">
                                    <p class="text-sm text-[#8A776B]">
                                        {{ $item->quantity }} ×
                                        Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                                    </p>

                                    <p class="mt-1 font-bold text-[#49372F]">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>

                                    @if ($item->discount_amount > 0)
                                        <p class="mt-1 text-xs text-[#9A775E]">
                                            Diskon Rp{{ number_format($item->discount_amount, 0, ',', '.') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Payment Summary --}}
            <div class="rounded-2xl border border-[#E8DCCB] bg-white p-6 shadow-sm">
                <h3 class="mb-5 font-bold text-[#3B2A23]">
                    Ringkasan Pembayaran
                </h3>

                <div class="ml-auto max-w-md space-y-3">
                    <div class="flex justify-between gap-4 text-sm text-[#6E5A4F]">
                        <span>Subtotal</span>
                        <span>
                            Rp{{ number_format($transaction->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 text-sm text-[#6E5A4F]">
                        <span>Diskon</span>
                        <span>
                            - Rp{{ number_format($transaction->discount_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-t border-[#F0E8DF] pt-3 text-sm font-semibold text-[#49372F]">
                        <span>Total Transaksi</span>
                        <span>
                            Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 text-sm text-[#6E5A4F]">
                        <span>DP Booking</span>
                        <span>
                            - Rp{{ number_format($transaction->booking_dp_amount, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-t border-[#E8DCCB] pt-3 text-sm font-bold text-[#49372F]">
                        <span>Sisa Tagihan</span>
                        <span>
                            Rp{{ number_format(max(0, $transaction->total_amount - $transaction->booking_dp_amount), 0, ',', '.') }}
                        </span>
                    </div>

                    @foreach ($transaction->payments as $transactionPayment)
                        <div class="flex justify-between gap-4 text-sm text-[#6E5A4F]">
                            <span>
                                Dibayar ({{ $paymentLabels[$transactionPayment->payment_method] ?? ucfirst($transactionPayment->payment_method) }})
                            </span>
                            <span>
                                Rp{{ number_format($transactionPayment->amount, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach

                    <div class="flex justify-between gap-4 border-t-2 border-[#49372F] pt-4 text-lg font-bold text-[#49372F]">
                        <span>Total Terbayar</span>
                        <span>
                            Rp{{ number_format($transaction->booking_dp_amount + $transaction->payments->sum('amount'), 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Uang Diterima dan Kembalian --}}
                    @if ($cashReceived !== null)
                        <div class="mt-4 space-y-3 rounded-xl border border-[#E8DCCB] bg-[#FAF7F2] p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#8A776B]">
                                Rincian Pembayaran Tunai
                            </p>

                            <div class="flex justify-between gap-4 text-sm text-[#6E5A4F]">
                                <span>Uang Diterima</span>
                                <span class="font-semibold text-[#49372F]">
                                    Rp{{ number_format($cashReceived, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4 border-t border-[#E8DCCB] pt-3 text-sm font-bold text-[#49372F]">
                                <span>Kembalian</span>
                                <span class="text-lg">
                                    Rp{{ number_format($cashChange ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($transaction->notes)
                    <div class="mt-6 rounded-xl bg-[#FAF7F2] p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#8A776B]">
                            Catatan Transaksi
                        </p>
                        <p class="mt-2 text-sm text-[#49372F]">
                            {{ $transaction->notes }}
                        </p>
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="rounded-2xl bg-[#49372F] p-6 text-center text-white">
                <img
                    src="{{ asset('images/Logo Gween.png') }}"
                    alt="Gween Salon"
                    class="mx-auto mb-3 h-14 w-auto object-contain"
                >
                <p class="text-sm font-semibold tracking-wide">
                    Terima kasih telah mempercayakan perawatan Anda kepada Gween Salon.
                </p>
                <p class="mt-1 text-xs text-[#E8DCCB]">
                    Beauty, Care & Confidence
                </p>
            </div>

        </div>
    </div>

    {{-- Print Style --}}
    <style>
        @media print {
            body {
                background: white !important;
            }

            nav,
            header,
            aside,
            button,
            a,
            [x-data] > div > div:first-child {
                display: none !important;
            }

            main {
                padding: 0 !important;
                margin: 0 !important;
            }

            .py-8 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }

            .shadow-sm {
                box-shadow: none !important;
            }

            .rounded-2xl {
                border-radius: 0 !important;
            }

            .mx-auto {
                max-width: 100% !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</x-app-layout>
