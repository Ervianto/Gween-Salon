
@php
    $paymentLabels = [
        'cash' => 'Tunai',
        'transfer' => 'Transfer',
        'qris' => 'QRIS',
        'debit' => 'Debit',
        'credit' => 'Kredit',
    ];

    $subtotal = (float) $transaction->subtotal;
    $discount = (float) $transaction->discount_amount;
    $total = (float) $transaction->total_amount;
    $dp = (float) $transaction->booking_dp_amount;
    $paidNow = (float) $transaction->payments->sum('amount');
    $totalPaid = $dp + $paidNow;
    $remaining = max(0, $total - $totalPaid);

    $paperWidth = $paper === '58' ? '52mm' : '72mm';

    // Ambil uang diterima dan kembalian dari catatan pembayaran tunai
    $cashReceived = null;
    $cashChange = null;

    foreach ($transaction->payments as $payment) {
        if ($payment->payment_method === 'cash' && $payment->notes) {
            if (preg_match('/Uang diterima:\s*([\d.]+)/', $payment->notes, $receivedMatch)) {
                $cashReceived = (float) $receivedMatch[1];
            }

            if (preg_match('/Kembalian:\s*([\d.]+)/', $payment->notes, $changeMatch)) {
                $cashChange = (float) $changeMatch[1];
            }
        }
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->transaction_number }} - Gween Salon</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #eee9e3;
            color: #29231f;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .toolbar {
            max-width: 420px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .toolbar a,
        .toolbar button {
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            background: #49372f;
            color: white;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .toolbar a.secondary {
            background: #a88769;
        }

        .receipt {
            width: {{ $paperWidth }};
            margin: 0 auto;
            padding: 4mm;
            background: white;
        }

        .center {
            text-align: center;
        }

        .logo {
            display: block;
            width: 30mm;
            max-height: 18mm;
            object-fit: contain;
            margin: 0 auto 5px;
        }

        .tagline {
            margin-top: 3px;
            font-size: 10px;
        }

        .separator {
            border: 0;
            border-top: 1px dashed #555;
            margin: 10px 0;
        }

        .meta-row,
        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin: 5px 0;
            line-height: 1.4;
        }

        .meta-row span:first-child,
        .summary-row span:first-child {
            flex-shrink: 0;
        }

        .meta-row span:last-child,
        .summary-row span:last-child {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .section-title {
            margin: 8px 0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
        }

        .item {
            margin: 9px 0;
        }

        .item-name {
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .item-detail {
            display: flex;
            justify-content: space-between;
            gap: 6px;
            margin-top: 3px;
            font-size: 11px;
        }

        .employee {
            margin-top: 3px;
            font-size: 10px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .grand-total {
            font-weight: 800;
            font-size: 14px;
        }

        .thank-you {
            margin: 12px 0 4px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.5;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .small {
            margin: 0;
            font-size: 10px;
            font-weight: 400;
            line-height: 1.5;
            text-align: center;
        }

        @media print {
            @page {
                size: {{ $paper }}mm auto;
                margin: 0;
            }

            html,
            body {
                width: {{ $paper }}mm;
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
            }

            .toolbar {
                display: none !important;
            }

            .receipt {
                width: {{ $paperWidth }};
                margin: 0 auto;
                padding: 3mm;
            }

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <div class="toolbar">
        <a href="{{ route('transactions.receipt', ['transaction' => $transaction->id, 'paper' => 58]) }}"
           class="{{ $paper === '58' ? 'secondary' : '' }}">
            Thermal 58 mm
        </a>

        <a href="{{ route('transactions.receipt', ['transaction' => $transaction->id, 'paper' => 80]) }}"
           class="{{ $paper === '80' ? 'secondary' : '' }}">
            Thermal 80 mm
        </a>

        <button onclick="window.print()">
            Cetak Struk
        </button>

        <a href="{{ route('transactions.show', $transaction->id) }}">
            Kembali
        </a>
    </div>

    <div class="receipt">

        
        {{-- Identitas Salon --}}
        <div class="center">
            @if($settings?->logo)
                <img
                    src="{{ asset('storage/' . $settings->logo) }}"
                    alt="{{ $settings->salon_name }}"
                    class="logo"
                >
            @else
                <img
                    src="{{ asset('images/Logo Gween.png') }}"
                    alt="Logo Gween"
                    class="logo"
                >
            @endif

            <p class="font-bold text-sm">
                {{ $settings?->salon_name ?? 'Gween Salon' }}
            </p>

            @if($settings?->tagline)
                <p class="tagline">{{ $settings->tagline }}</p>
            @endif

            @if($settings?->address)
                <p class="text-[9px] leading-relaxed">
                    {{ $settings->address }}
                </p>
            @endif

            @if($settings?->phone)
                <p class="text-[9px]">
                    Telp: {{ $settings->phone }}
                </p>
            @endif
        </div>

        <hr class="separator">

        {{-- Informasi Transaksi --}}
        <div class="meta-row">
            <span>No. Transaksi</span>
            <span>{{ $transaction->transaction_number }}</span>
        </div>

        <div class="meta-row">
            <span>Tanggal</span>
            <span>{{ $transaction->transaction_date->format('d/m/Y H:i') }}</span>
        </div>

        <div class="meta-row">
            <span>Kasir</span>
            <span>{{ $transaction->creator?->name ?? '-' }}</span>
        </div>

        <div class="meta-row">
            <span>Pelanggan</span>
            <span>{{ $transaction->customer?->name ?? 'Pelanggan Umum' }}</span>
        </div>

        <hr class="separator">

        {{-- Daftar Item --}}
        <p class="section-title">Rincian Pembelian</p>

        @foreach ($transaction->items as $item)
            <div class="item">
                <div class="item-name">
                    {{ $item->item_name }}
                </div>

                <div class="item-detail">
                    <span>
                        {{ $item->quantity }} x Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                    </span>

                    <span>
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </span>
                </div>

                @if ($item->item_type === 'service' && $item->employees->isNotEmpty())
                    <div class="employee">
                        Stylist:
                        {{ $item->employees->map(fn ($assigned) => $assigned->employee?->user?->name ?? $assigned->employee?->employee_code ?? '-')->implode(', ') }}
                    </div>
                @endif

                @if ($item->item_type === 'product' && $item->unit)
                    <div class="employee">
                        Satuan: {{ $item->unit }}
                    </div>
                @endif
            </div>
        @endforeach

        <hr class="separator">

        {{-- Ringkasan --}}
        <div class="summary-row">
            <span>Subtotal</span>
            <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>

        @if ($discount > 0)
            <div class="summary-row">
                <span>Diskon</span>
                <span>- Rp{{ number_format($discount, 0, ',', '.') }}</span>
            </div>
        @endif

        <div class="summary-row grand-total">
            <span>TOTAL</span>
            <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
        </div>

        @if ($dp > 0)
            <div class="summary-row">
                <span>DP Booking</span>
                <span>- Rp{{ number_format($dp, 0, ',', '.') }}</span>
            </div>
        @endif

        <div class="summary-row">
            <span>Sisa Tagihan</span>
            <span>Rp{{ number_format($remaining, 0, ',', '.') }}</span>
        </div>

        <hr class="separator">

        {{-- Pembayaran --}}
        <p class="section-title">Pembayaran</p>

        @foreach ($transaction->payments as $transactionPayment)
            <div class="summary-row">
                <span>{{ $paymentLabels[$transactionPayment->payment_method] ?? ucfirst($transactionPayment->payment_method) }}</span>
                <span>Rp{{ number_format($transactionPayment->amount, 0, ',', '.') }}</span>
            </div>
        @endforeach

        <div class="summary-row grand-total">
            <span>Total Terbayar</span>
            <span>Rp{{ number_format($totalPaid, 0, ',', '.') }}</span>
        </div>

        {{-- Uang Tunai dan Kembalian --}}
        @if ($cashReceived !== null)
            <hr class="separator">

            <div class="summary-row">
                <span>Uang Diterima</span>
                <span>Rp{{ number_format($cashReceived, 0, ',', '.') }}</span>
            </div>

            <div class="summary-row grand-total">
                <span>Kembalian</span>
                <span>Rp{{ number_format($cashChange ?? 0, 0, ',', '.') }}</span>
            </div>
        @endif

        @if ($transaction->notes)
            <hr class="separator">
            <p class="section-title">Catatan</p>
            <p class="small">{{ $transaction->notes }}</p>
        @endif

        <hr class="separator">

        {{-- Footer --}}
        <div class="center">
            <p class="thank-you">
                {{ $settings?->receipt_footer ?: 'TERIMA KASIH TELAH MEMILIH ' . ($settings?->salon_name ?? 'GWEEN SALON') }}
            </p>

            <p class="small">
                Semoga hari Anda menyenangkan.
                <br>
                Sampai jumpa kembali!
            </p>
        </div>
    </div>

</body>
</html>
