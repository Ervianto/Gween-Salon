
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan Gween Salon</title>

    <style>
        @page {
            margin: 35px 35px 45px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #3B2A23;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            font-size: 18px;
            color: #3B2A23;
            margin: 0 0 5px;
        }

        .header h2 {
            font-size: 13px;
            margin: 0;
            letter-spacing: 1px;
        }

        .period {
            margin-top: 8px;
            font-size: 9px;
        }

        .section-title {
            background: #3B2A23;
            color: white;
            padding: 7px;
            font-weight: bold;
            margin-top: 16px;
            margin-bottom: 7px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th, td {
            border: 1px solid #cfc6bf;
            padding: 6px;
        }

        th {
            background: #e8dccb;
            color: #3B2A23;
            text-align: center;
            font-weight: bold;
        }

        .summary td:first-child {
            width: 35%;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total {
            background: #f1e9df;
            font-weight: bold;
        }

        .signature {
            width: 100%;
            margin-top: 35px;
            page-break-inside: avoid;
        }

        .signature td {
            border: none;
            width: 50%;
            text-align: center;
            padding-top: 5px;
        }

        .signature-space {
            height: 55px;
        }

        .footer {
            position: fixed;
            bottom: -25px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #777;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>

    {{-- KOP LAPORAN --}}
    <div class="header">
        <h1>GWEEN HAIR & BEAUTY STUDIO</h1>
        <h2>LAPORAN PENDAPATAN</h2>

        <div class="period">
            Periode:
            {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
            s.d.
            {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
        </div>
    </div>

    {{-- RINGKASAN PENJUALAN --}}
    <div class="section-title">A. RINGKASAN PENJUALAN</div>

    <table class="summary">
        <tr>
            <td>Jumlah Transaksi</td>
            <td class="text-right">
                {{ number_format($totalTransactions, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Penjualan Layanan</td>
            <td class="text-right">
                Rp {{ number_format($serviceRevenue, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Penjualan Produk</td>
            <td class="text-right">
                Rp {{ number_format($productRevenue, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Total Diskon</td>
            <td class="text-right">
                Rp {{ number_format($totalDiscount, 0, ',', '.') }}
            </td>
        </tr>

        <tr class="total">
            <td>TOTAL PENJUALAN BERSIH</td>
            <td class="text-right">
                Rp {{ number_format($totalSales, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    {{-- RINGKASAN PENERIMAAN --}}
    <div class="section-title">B. RINGKASAN PENERIMAAN UANG</div>

    <table class="summary">
        <tr>
            <td>Penerimaan DP Booking</td>
            <td class="text-right">
                Rp {{ number_format($totalDp, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Penerimaan Pembayaran POS</td>
            <td class="text-right">
                Rp {{ number_format($totalPos, 0, ',', '.') }}
            </td>
        </tr>

        <tr class="total">
            <td>TOTAL UANG MASUK</td>
            <td class="text-right">
                Rp {{ number_format($totalReceipts, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="section-title">C. DAFTAR TRANSAKSI</div>

    <table>
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="15%">Nomor Transaksi</th>
                <th width="14%">Tanggal</th>
                <th width="18%">Pelanggan</th>
                <th width="15%">Kasir</th>
                <th width="12%">Subtotal</th>
                <th width="10%">Diskon</th>
                <th width="12%">Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transactions as $index => $transaction)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>

                    <td>{{ $transaction->transaction_number }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $transaction->customer_name ?: optional($transaction->customer)->name ?: 'Umum' }}
                    </td>

                    <td>
                        {{ optional($transaction->creator)->name ?? '-' }}
                    </td>

                    <td class="text-right">
                        {{ number_format($transaction->subtotal, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        {{ number_format($transaction->discount_amount, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        {{ number_format($transaction->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- RINCIAN PENERIMAAN --}}
    <div class="section-title page-break">
        D. RINCIAN PENERIMAAN UANG
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="18%">Jenis Penerimaan</th>
                <th width="20%">Tanggal Pembayaran</th>
                <th width="25%">Nomor Referensi</th>
                <th width="15%">Metode Pembayaran</th>
                <th width="17%">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @php
                $paymentNumber = 1;
            @endphp

            @forelse($bookingPayments as $payment)
                <tr>
                    <td class="text-center">{{ $paymentNumber++ }}</td>
                    <td>DP Booking</td>
                    <td>
                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') }}
                    </td>
                    <td>{{ optional($payment->booking)->booking_code ?? '-' }}</td>
                    <td class="text-center">{{ strtoupper($payment->payment_method) }}</td>
                    <td class="text-right">
                        {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
            @endforelse

            @forelse($posPayments as $payment)
                <tr>
                    <td class="text-center">{{ $paymentNumber++ }}</td>
                    <td>Pembayaran POS</td>
                    <td>
                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        {{ optional($payment->transaction)->transaction_number ?? '-' }}
                    </td>
                    <td class="text-center">{{ strtoupper($payment->payment_method) }}</td>
                    <td class="text-right">
                        {{ number_format($payment->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
            @endforelse

            @if($bookingPayments->isEmpty() && $posPayments->isEmpty())
                <tr>
                    <td colspan="6" class="text-center">
                        Tidak ada penerimaan pada periode ini.
                    </td>
                </tr>
            @endif

            <tr class="total">
                <td colspan="5" class="text-right">TOTAL PENERIMAAN</td>
                <td class="text-right">
                    {{ number_format($totalReceipts, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="signature">
        <tr>
            <td>
                Mengetahui,<br>
                Pemilik Gween Salon
                <div class="signature-space"></div>
                (........................................)
            </td>

            <td>
                Dibuat oleh,<br>
                Administrasi / Kasir
                <div class="signature-space"></div>
                (........................................)
            </td>
        </tr>
    </table>

    <div class="footer">
        Gween Hair & Beauty Studio — Laporan Pendapatan
    </div>

</body>
</html>
