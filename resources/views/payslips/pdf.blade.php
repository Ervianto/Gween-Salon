<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $item->employee->user?->name ?? '-' }}</title>

    <style>
        @page {
            margin: 28px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #352820;
            line-height: 1.5;
        }

        .header {
            border-bottom: 3px solid #49372F;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .header-table,
        .info-table,
        .detail-table,
        .summary-table,
        .payment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo {
            width: 75px;
            height: auto;
        }

        .salon-name {
            font-size: 19px;
            font-weight: bold;
            color: #3B2A23;
            margin: 0;
        }

        .salon-info {
            font-size: 9px;
            color: #75675F;
        }

        .document-title {
            text-align: center;
            margin: 20px 0;
        }

        .document-title h2 {
            font-size: 17px;
            color: #3B2A23;
            margin: 0;
        }

        .document-title p {
            margin: 4px 0 0;
            color: #75675F;
        }

        .section-title {
            background: #49372F;
            color: white;
            padding: 7px 9px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 8px;
        }

        .info-table td {
            padding: 4px 5px;
            vertical-align: top;
        }

        .label {
            width: 125px;
            color: #75675F;
        }

        .detail-table th,
        .detail-table td,
        .payment-table th,
        .payment-table td {
            border: 1px solid #E5DDD5;
            padding: 7px;
        }

        .detail-table th,
        .payment-table th {
            background: #F3EEE9;
            color: #49372F;
            text-align: left;
        }

        .amount {
            text-align: right;
            white-space: nowrap;
        }

        .summary-table {
            margin-top: 12px;
        }

        .summary-table td {
            padding: 5px 7px;
        }

        .summary-table .total {
            background: #49372F;
            color: white;
            font-size: 13px;
            font-weight: bold;
        }

        .summary-table .total td {
            padding: 10px 7px;
        }

        .payment-status {
            display: inline-block;
            padding: 4px 8px;
            background: #F3EEE9;
            color: #49372F;
            font-weight: bold;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            font-size: 9px;
            color: #8A7D74;
            border-top: 1px solid #E5DDD5;
            padding-top: 10px;
        }

        .text-right {
            text-align: right;
        }

        .muted {
            color: #75675F;
        }
    </style>
</head>

<body>

    @php
        $money = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');

        $totalPaid = (float) $item->payments->sum('amount');
        $netSalary = (float) $item->net_salary;
        $remaining = max(0, $netSalary - $totalPaid);

        $logoData = null;

        if (isset($logoPath) && file_exists($logoPath)) {
            $logoExtension = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
            $logoMime = $logoExtension === 'jpg' ? 'jpeg' : $logoExtension;
            $logoData = 'data:image/' . $logoMime . ';base64,' .
                base64_encode(file_get_contents($logoPath));
        }
    @endphp

    {{-- IDENTITAS SALON --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td width="90">
                    @if($logoData)
                        <img src="{{ $logoData }}" class="logo">
                    @endif
                </td>

                <td>
                    <p class="salon-name">
                        {{ $settings?->salon_name ?? 'Gween Salon' }}
                    </p>

                    @if($settings?->tagline)
                        <div class="salon-info">{{ $settings->tagline }}</div>
                    @endif

                    @if($settings?->address)
                        <div class="salon-info">{{ $settings->address }}</div>
                    @endif

                    @if($settings?->phone)
                        <div class="salon-info">Telp: {{ $settings->phone }}</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- JUDUL --}}
    <div class="document-title">
        <h2>SLIP GAJI KARYAWAN</h2>
        <p>{{ $item->payroll->period_name }}</p>
    </div>

    {{-- IDENTITAS KARYAWAN --}}
    <div class="section-title">INFORMASI KARYAWAN</div>

    <table class="info-table">
        <tr>
            <td class="label">Nama Karyawan</td>
            <td>: {{ $item->employee->user?->name ?? '-' }}</td>
            <td class="label">Kode Karyawan</td>
            <td>: {{ $item->employee->employee_code }}</td>
        </tr>

        <tr>
            <td class="label">Jabatan</td>
            <td>: {{ $item->employee->position }}</td>
            <td class="label">Nomor Payroll</td>
            <td>: {{ $item->payroll->payroll_number }}</td>
        </tr>

        <tr>
            <td class="label">Periode</td>
            <td colspan="3">
                : {{ $item->payroll->date_from->format('d/m/Y') }}
                - {{ $item->payroll->date_to->format('d/m/Y') }}
            </td>
        </tr>
    </table>

    {{-- PENDAPATAN --}}
    <div class="section-title">RINCIAN PENDAPATAN</div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Komponen</th>
                <th class="amount">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Gaji Pokok (sesuai periode payroll)</td>
                <td class="amount">{{ $money($item->basic_salary) }}</td>
            </tr>

            <tr>
                <td>Komisi Layanan</td>
                <td class="amount">{{ $money($item->commission_amount) }}</td>
            </tr>

            <tr>
                <td>Tunjangan</td>
                <td class="amount">{{ $money($item->allowances) }}</td>
            </tr>

            <tr>
                <td>Bonus</td>
                <td class="amount">{{ $money($item->bonuses) }}</td>
            </tr>

            @foreach($item->components->where('component_type', 'allowance') as $component)
                <tr>
                    <td>{{ $component->component_name }}</td>
                    <td class="amount">{{ $money($component->amount) }}</td>
                </tr>
            @endforeach

            @foreach($item->components->where('component_type', 'bonus') as $component)
                <tr>
                    <td>{{ $component->component_name }}</td>
                    <td class="amount">{{ $money($component->amount) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- POTONGAN --}}
    <div class="section-title">RINCIAN POTONGAN</div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Komponen</th>
                <th class="amount">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Potongan Alpa ({{ $item->absence_days }} hari)</td>
                <td class="amount">{{ $money($item->absence_deduction_total) }}</td>
            </tr>

            <tr>
                <td>Potongan Izin ({{ $item->permission_days }} hari)</td>
                <td class="amount">{{ $money($item->permission_deduction_total) }}</td>
            </tr>

            <tr>
                <td>Potongan Pinjaman</td>
                <td class="amount">{{ $money($item->loan_deduction) }}</td>
            </tr>

            <tr>
                <td>Potongan Lainnya</td>
                <td class="amount">{{ $money($item->other_deductions) }}</td>
            </tr>

            @foreach($item->components->where('component_type', 'deduction') as $component)
                <tr>
                    <td>{{ $component->component_name }}</td>
                    <td class="amount">{{ $money($component->amount) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- RINGKASAN --}}
    <table class="summary-table">
        <tr>
            <td>Total Potongan</td>
            <td class="amount">{{ $money($item->total_deductions) }}</td>
        </tr>

        <tr class="total">
            <td>GAJI BERSIH</td>
            <td class="amount">{{ $money($item->net_salary) }}</td>
        </tr>
    </table>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="section-title">RIWAYAT PEMBAYARAN GAJI</div>

    <table class="payment-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Referensi</th>
                <th class="amount">Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse($item->payments->sortBy('payment_date') as $payment)
                <tr>
                    <td>{{ $payment->payment_date?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ ucfirst($payment->payment_method) }}</td>
                    <td>{{ $payment->reference_number ?: '-' }}</td>
                    <td class="amount">{{ $money($payment->amount) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">
                        Belum ada pembayaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td>Total Gaji Bersih</td>
            <td class="amount">{{ $money($netSalary) }}</td>
        </tr>

        <tr>
            <td>Total Sudah Dibayar</td>
            <td class="amount">{{ $money($totalPaid) }}</td>
        </tr>

        <tr>
            <td>Sisa Pembayaran</td>
            <td class="amount">{{ $money($remaining) }}</td>
        </tr>

        <tr>
            <td>Status Pembayaran</td>
            <td class="amount">
                <span class="payment-status">
                    {{ $remaining <= 0 ? 'LUNAS' : ($totalPaid > 0 ? 'DIBAYAR SEBAGIAN' : 'BELUM DIBAYAR') }}
                </span>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini diterbitkan secara elektronik oleh
        {{ $settings?->salon_name ?? 'Gween Salon' }}.
        <br>
        Slip gaji ini merupakan dokumen pribadi karyawan.
    </div>

</body>
</html>