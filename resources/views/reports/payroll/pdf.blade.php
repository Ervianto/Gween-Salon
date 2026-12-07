<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penggajian</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
            color: #333;
        }

        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 4px;
            color: #3B2A23;
        }

        h2 {
            font-size: 13px;
            margin-top: 20px;
            color: #3B2A23;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            border: 1px solid #D6C8B8;
            padding: 6px;
            vertical-align: middle;
        }

        th {
            background: #3B2A23;
            color: white;
            text-align: center;
        }

        .summary td:first-child {
            width: 65%;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            font-size: 9px;
            text-align: right;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <h1>GWEEN BEAUTY SALON</h1>
    <div class="subtitle">
        <strong>LAPORAN PENGGAJIAN</strong><br>
        Periode:
        {{ $dateFrom ?: 'Semua Periode' }}
        s/d
        {{ $dateTo ?: 'Semua Periode' }}
    </div>

    <h2>1. Ringkasan Penggajian</h2>

    <table class="summary">
        <tr>
            <td>Jumlah Payroll</td>
            <td>{{ $summary['payroll_count'] }}</td>
        </tr>
        <tr>
            <td>Jumlah Data Penggajian</td>
            <td>{{ $summary['employee_count'] }}</td>
        </tr>
        <tr>
            <td>Gaji Pokok</td>
            <td class="text-right">Rp {{ number_format($summary['basic_salary'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Komisi</td>
            <td class="text-right">Rp {{ number_format($summary['commission'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Tunjangan</td>
            <td class="text-right">Rp {{ number_format($summary['allowances'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Bonus</td>
            <td class="text-right">Rp {{ number_format($summary['bonuses'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Total Potongan</td>
            <td class="text-right">Rp {{ number_format($summary['deductions'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Gaji Bersih</td>
            <td class="text-right">Rp {{ number_format($summary['net_salary'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Sudah Dibayar</td>
            <td class="text-right">Rp {{ number_format($summary['paid'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Sisa Pembayaran</td>
            <td class="text-right">Rp {{ number_format($summary['remaining'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <h2>2. Rincian Penggajian Pegawai</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Payroll</th>
                <th>Periode</th>
                <th>Kode</th>
                <th>Nama Pegawai</th>
                <th>Gaji Pokok</th>
                <th>Komisi</th>
                <th>Tunjangan</th>
                <th>Bonus</th>
                <th>Potongan</th>
                <th>Gaji Bersih</th>
                <th>Dibayar</th>
                <th>Sisa</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($items as $index => $item)
                @php
                    $payroll = $item->payroll;
                    $employee = $item->employee;
                    $paid = $item->payments->sum('amount');
                @endphp

                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $payroll->payroll_number }}</td>
                    <td>{{ $payroll->period_name }}</td>
                    <td>{{ $employee?->employee_code ?? '-' }}</td>
                    <td>{{ $employee?->user?->name ?? '-' }}</td>
                    <td class="text-right">{{ number_format($item->basic_salary, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->commission_amount, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->allowances, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->bonuses, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->total_deductions, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->net_salary, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($paid, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->net_salary - $paid, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="text-center">
                        Tidak ada data penggajian.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>