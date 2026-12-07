
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi Gween Salon</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 30px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #3B2A23;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 18px;
            margin: 0 0 5px;
            color: #3B2A23;
        }

        .header p {
            margin: 3px 0;
        }

        h2 {
            text-align: center;
            font-size: 15px;
            margin: 15px 0 5px;
        }

        .period {
            text-align: center;
            margin-bottom: 18px;
            font-size: 11px;
        }

        .section-title {
            background: #3B2A23;
            color: white;
            padding: 7px;
            font-size: 11px;
            font-weight: bold;
            margin-top: 16px;
            margin-bottom: 7px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #bbb;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #E8DCCB;
            color: #3B2A23;
            font-weight: bold;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary td:first-child {
            width: 65%;
        }

        .summary td:last-child {
            text-align: right;
            font-weight: bold;
        }

        .total {
            background: #E8DCCB;
            font-weight: bold;
        }

        .net-profit {
            background: #D9EAD3;
            font-weight: bold;
            font-size: 12px;
        }

        .net-loss {
            background: #F4CCCC;
            font-weight: bold;
            font-size: 12px;
        }

        .note {
            font-size: 9px;
            color: #666;
            margin-top: 12px;
        }

        .signature {
            width: 100%;
            margin-top: 35px;
            border: none;
        }

        .signature td {
            border: none;
            width: 50%;
            text-align: center;
            padding: 5px;
        }

        .signature-space {
            height: 55px;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #777;
        }
    </style>
</head>

<body>

    {{-- KOP LAPORAN --}}
    <div class="header">
        <h1>GWEEN HAIR & BEAUTY STUDIO</h1>
        <p>Beauty, Care & Confidence</p>
    </div>

    <h2>LAPORAN LABA RUGI</h2>

    <div class="period">
        Periode:
        <strong>
            {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
            -
            {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
        </strong>
    </div>

    {{-- RINGKASAN LABA RUGI --}}
    <div class="section-title">
        A. RINGKASAN LABA RUGI
    </div>

    <table class="summary">
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah (Rp)</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Jumlah Transaksi</td>
                <td>{{ number_format($totalTransactions, 0, ',', '.') }} transaksi</td>
            </tr>

            <tr>
                <td>Pendapatan Layanan</td>
                <td>Rp {{ number_format($serviceRevenue, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td>Pendapatan Produk</td>
                <td>Rp {{ number_format($productRevenue, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td>Total Diskon</td>
                <td>Rp {{ number_format($totalDiscount, 0, ',', '.') }}</td>
            </tr>

            <tr class="total">
                <td>TOTAL PENDAPATAN</td>
                <td>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td>Harga Pokok Penjualan (HPP) Produk</td>
                <td>Rp {{ number_format($productCost, 0, ',', '.') }}</td>
            </tr>

            <tr class="total">
                <td>LABA KOTOR</td>
                <td>Rp {{ number_format($grossProfit, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td>Komisi Stylist</td>
                <td>Rp {{ number_format($totalCommission, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td>Pengeluaran Operasional</td>
                <td>Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
            </tr>

            <tr class="{{ $netProfit >= 0 ? 'net-profit' : 'net-loss' }}">
                <td>LABA / RUGI BERSIH ({{ $profitStatus }})</td>
                <td>Rp {{ number_format($netProfit, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- RINCIAN PENGELUARAN --}}
    <div class="section-title">
        B. RINCIAN PENGELUARAN OPERASIONAL
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="17%">Kategori</th>
                <th width="13%">Jumlah Transaksi</th>
                <th width="25%">Total Pengeluaran</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($expenseDetails as $index => $expense)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $expense->category?->name ?? 'Tanpa Kategori' }}</td>
                    <td class="text-center">
                        {{ $expense->total_transactions }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($expense->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Tidak ada pengeluaran pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr class="total">
                <td colspan="3">TOTAL PENGELUARAN</td>
                <td class="text-right">
                    Rp {{ number_format($totalExpenses, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- RINCIAN KOMISI --}}
    <div class="section-title">
        C. RINCIAN KOMISI STYLIST
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th>Nama Stylist</th>
                <th>Nomor Transaksi</th>
                <th>Layanan</th>
                <th>Persentase</th>
                <th>Dasar Komisi</th>
                <th>Jumlah Komisi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($commissionDetails as $index => $commission)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $commission->employee?->name ?? '-' }}</td>
                    <td>{{ $commission->transaction?->transaction_number ?? '-' }}</td>
                    <td>{{ $commission->transactionItem?->item_name ?? '-' }}</td>
                    <td class="text-center">
                        {{ number_format($commission->commission_rate, 2, ',', '.') }}%
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($commission->commission_base, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($commission->commission_amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Tidak ada komisi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr class="total">
                <td colspan="6">TOTAL KOMISI STYLIST</td>
                <td class="text-right">
                    Rp {{ number_format($totalCommission, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- CATATAN --}}
    <div class="note">
        <strong>Catatan:</strong>
        <ul>
            <li>HPP dihitung berdasarkan snapshot harga pokok produk pada transaksi.</li>
            <li>Biaya bahan untuk layanan belum diperhitungkan dalam laporan ini.</li>
            <li>Komisi dihitung berdasarkan tanggal pencatatan komisi.</li>
            <li>Pengeluaran operasional dihitung berdasarkan tanggal pengeluaran.</li>
        </ul>
    </div>

    {{-- TANDA TANGAN --}}
    <table class="signature">
        <tr>
            <td>
                Dibuat oleh,
                <div class="signature-space"></div>
                <strong>( .................................... )</strong>
            </td>

            <td>
                Mengetahui,
                <div class="signature-space"></div>
                <strong>( .................................... )</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Sistem Manajemen Gween Salon.
    </div>

</body>
</html>
