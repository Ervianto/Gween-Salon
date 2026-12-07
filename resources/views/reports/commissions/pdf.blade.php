
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Komisi Stylist</title>

    <style>
        @page {
            margin: 30px 30px 40px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #3B2A23;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 17px;
            color: #3B2A23;
            margin: 0 0 5px;
        }

        .header h2 {
            font-size: 12px;
            margin: 0;
            letter-spacing: 1px;
        }

        .period {
            margin-top: 8px;
            font-size: 9px;
        }

        .filter-info {
            margin-top: 5px;
            font-size: 8px;
        }

        .section-title {
            background: #3B2A23;
            color: white;
            padding: 7px;
            font-weight: bold;
            margin-top: 15px;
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
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .signature td {
            border: none;
            width: 50%;
            text-align: center;
        }

        .signature-space {
            height: 55px;
        }

        .footer {
            position: fixed;
            bottom: -22px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7px;
            color: #777;
        }
    </style>
</head>

<body>

    {{-- KOP LAPORAN --}}
    <div class="header">
        <h1>GWEEN HAIR & BEAUTY STUDIO</h1>
        <h2>LAPORAN KOMISI STYLIST</h2>

        <div class="period">
            Periode:
            {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
            s.d.
            {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
        </div>

        <div class="filter-info">
            Stylist:
            @if($employeeId)
                {{ optional($commissions->first()?->employee)->name
                    ?? optional($commissions->first()?->employee?->user)->name
                    ?? 'Stylist terpilih' }}
            @else
                Semua Stylist
            @endif

            &nbsp; | &nbsp;

            Status:
            {{ $status === 'paid'
                ? 'Sudah Dibayar'
                : ($status === 'unpaid' ? 'Belum Dibayar' : 'Semua Status') }}
        </div>
    </div>

    {{-- RINGKASAN KOMISI --}}
    <div class="section-title">
        A. RINGKASAN KOMISI
    </div>

    <table>
        <tr>
            <td width="70%">Jumlah Stylist</td>
            <td class="text-right">
                {{ number_format($totalStylists, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Total Komisi</td>
            <td class="text-right">
                Rp {{ number_format($totalCommission, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Komisi Sudah Dibayar</td>
            <td class="text-right">
                Rp {{ number_format($paidCommission, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Komisi Belum Dibayar</td>
            <td class="text-right">
                Rp {{ number_format($unpaidCommission, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    {{-- RINGKASAN PER STYLIST --}}
    <div class="section-title">
        B. RINGKASAN KOMISI PER STYLIST
    </div>

    <table>
        <thead>
            <tr>
                <th width="8%">No.</th>
                <th>Nama Stylist</th>
                <th>Jumlah Layanan</th>
                <th>Total Komisi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($stylistSummaries as $employeeCommissions)
                @php
                    $employee = $employeeCommissions->first()->employee;

                    $employeeName = $employee?->name
                        ?? $employee?->user?->name
                        ?? 'Stylist tidak diketahui';
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $employeeName }}</td>
                    <td class="text-center">
                        {{ $employeeCommissions->count() }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($employeeCommissions->sum('commission_amount'), 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Tidak ada data komisi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- RINCIAN KOMISI --}}
    <div class="section-title">
        C. RINCIAN KOMISI STYLIST
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th>Tanggal</th>
                <th>Nomor Transaksi</th>
                <th>Layanan</th>
                <th>Nama Stylist</th>
                <th>Dasar Komisi</th>
                <th>Persentase</th>
                <th>Jumlah Komisi</th>
                <th>Status</th>
                <th>Tanggal Dibayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse($commissions as $commission)
                @php
                    $employee = $commission->employee;

                    $employeeName = $employee?->name
                        ?? $employee?->user?->name
                        ?? 'Stylist tidak diketahui';
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $commission->transaction?->transaction_date?->format('d/m/Y') ?? '-' }}
                    </td>

                    <td>
                        {{ $commission->transaction?->transaction_number ?? '-' }}
                    </td>

                    <td>
                        {{ $commission->transactionItem?->item_name ?? '-' }}
                    </td>

                    <td>{{ $employeeName }}</td>

                    <td class="text-right">
                        {{ number_format($commission->commission_base, 0, ',', '.') }}
                    </td>

                    <td class="text-center">
                        {{ number_format($commission->commission_rate, 2, ',', '.') }}%
                    </td>

                    <td class="text-right">
                        {{ number_format($commission->commission_amount, 0, ',', '.') }}
                    </td>

                    <td class="text-center">
                        {{ $commission->status === 'paid'
                            ? 'Sudah Dibayar'
                            : 'Belum Dibayar' }}
                    </td>

                    <td class="text-center">
                        {{ $commission->paid_at?->format('d/m/Y') ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">
                        Tidak ada rincian komisi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="section-title">
        D. RIWAYAT PEMBAYARAN KOMISI
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th>Nomor Pembayaran</th>
                <th>Tanggal Pembayaran</th>
                <th>Nama Stylist</th>
                <th>Metode Pembayaran</th>
                <th>Total Pembayaran</th>
                <th>Diproses Oleh</th>
            </tr>
        </thead>

        <tbody>
            @forelse($payouts as $payout)
                @php
                    $employee = $payout->employee;

                    $employeeName = $employee?->name
                        ?? $employee?->user?->name
                        ?? 'Stylist tidak diketahui';
                @endphp

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>{{ $payout->payout_number }}</td>

                    <td>
                        {{ $payout->paid_at?->format('d/m/Y H:i') }}
                    </td>

                    <td>{{ $employeeName }}</td>

                    <td class="text-center">
                        {{ strtoupper($payout->payment_method) }}
                    </td>

                    <td class="text-right">
                        {{ number_format($payout->total_amount, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $payout->processor?->name ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Tidak ada riwayat pembayaran pada periode ini.
                    </td>
                </tr>
            @endforelse

            <tr class="total">
                <td colspan="5" class="text-right">
                    TOTAL PEMBAYARAN
                </td>

                <td class="text-right">
                    Rp {{ number_format($totalPayout, 0, ',', '.') }}
                </td>

                <td></td>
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
                Administrasi

                <div class="signature-space"></div>

                (........................................)
            </td>
        </tr>
    </table>

    <div class="footer">
        Gween Hair & Beauty Studio — Laporan Komisi Stylist
    </div>

</body>
</html>
