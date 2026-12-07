<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\TransactionPayment;
use App\Models\BookingPayment;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class RevenueReportExport implements WithMultipleSheets
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function sheets(): array
    {
        return [
            new RevenueSummarySheet($this->dateFrom, $this->dateTo),
            new RevenueTransactionsSheet($this->dateFrom, $this->dateTo),
            new RevenuePaymentsSheet($this->dateFrom, $this->dateTo),
        ];
    }
}

class RevenueSummarySheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function title(): string
    {
        return 'Ringkasan Pendapatan';
    }

    public function array(): array
    {
        $transactions = Transaction::query()
            ->where('status', 'paid')
            ->whereBetween(DB::raw('DATE(transaction_date)'), [
                $this->dateFrom,
                $this->dateTo,
            ]);

        $totalSales = (clone $transactions)->sum('total_amount');
        $totalDiscount = (clone $transactions)->sum('discount_amount');
        $totalTransactions = (clone $transactions)->count();

        $items = TransactionItem::query()
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid')
                    ->whereBetween(DB::raw('DATE(transaction_date)'), [
                        $this->dateFrom,
                        $this->dateTo,
                    ]);
            });

        $serviceSales = (clone $items)
            ->where('item_type', 'service')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        $productSales = (clone $items)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        $totalDp = BookingPayment::query()
            ->whereBetween(DB::raw('DATE(paid_at)'), [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->sum('amount');

        $totalPos = TransactionPayment::query()
            ->whereBetween(DB::raw('DATE(paid_at)'), [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->whereHas('transaction', fn ($q) => $q->where('status', 'paid'))
            ->sum('amount');

        $methods = BookingPayment::query()
            ->whereBetween(DB::raw('DATE(paid_at)'), [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->select('payment_method', DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get()
            ->concat(
                TransactionPayment::query()
                    ->whereBetween(DB::raw('DATE(paid_at)'), [
                        $this->dateFrom,
                        $this->dateTo,
                    ])
                    ->whereHas('transaction', fn ($q) => $q->where('status', 'paid'))
                    ->select('payment_method', DB::raw('SUM(amount) as total'))
                    ->groupBy('payment_method')
                    ->get()
            )
            ->groupBy('payment_method');

        $rows = [
            ['GWEEN HAIR & BEAUTY STUDIO'],
            ['LAPORAN PENDAPATAN'],
            ['Periode', $this->dateFrom . ' s.d. ' . $this->dateTo],
            [],
            ['RINGKASAN PENJUALAN'],
            ['Keterangan', 'Jumlah'],
            ['Total Transaksi', $totalTransactions],
            ['Penjualan Layanan', (float) $serviceSales],
            ['Penjualan Produk', (float) $productSales],
            ['Total Diskon', (float) $totalDiscount],
            ['Total Penjualan Bersih', (float) $totalSales],
            [],
            ['RINGKASAN PENERIMAAN UANG'],
            ['Penerimaan DP Booking', (float) $totalDp],
            ['Penerimaan Pembayaran POS', (float) $totalPos],
            ['Total Uang Masuk', (float) ($totalDp + $totalPos)],
            [],
            ['RINCIAN METODE PEMBAYARAN'],
            ['Metode Pembayaran', 'Jumlah'],
        ];

        foreach ($methods as $method => $payments) {
            $rows[] = [
                $method,
                (float) $payments->sum('total'),
            ];
        }

        return $rows;
    }
    public function styles(Worksheet $sheet): array
    {
        // Gabungkan judul laporan
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');
        $sheet->mergeCells('A3:B3');

        // Judul utama
        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '3B2A23'],
            ],
            'alignment' => [
                'horizontal' => 'center',
            ],
        ]);

        // Subjudul
        $sheet->getStyle('A2:B2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 13,
                'color' => ['rgb' => 'A88769'],
            ],
            'alignment' => [
                'horizontal' => 'center',
            ],
        ]);

        // Periode laporan
        $sheet->getStyle('A3:B3')->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 10,
            ],
            'alignment' => [
                'horizontal' => 'center',
            ],
        ]);

        // Baris judul bagian
        foreach ([5, 13, 18] as $row) {
            $sheet->mergeCells("A{$row}:B{$row}");

            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '3B2A23'],
                ],
            ]);
        }

        // Header tabel
        foreach ([6, 19] as $row) {
            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'A88769'],
                ],
                'alignment' => [
                    'horizontal' => 'center',
                ],
            ]);
        }

        // Format Rupiah
        $sheet->getStyle('B8:B11')->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle('B14:B16')->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        // Penekanan total penjualan dan uang masuk
        foreach ([11, 16] as $row) {
            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => '3B2A23'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'E8DCCB'],
                ],
            ]);
        }

        // Border tabel
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle("A5:B{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => 'D6C8B8'],
                ],
            ],
        ]);

        return [];
    }
}

class RevenueTransactionsSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function title(): string
    {
        return 'Daftar Transaksi';
    }

    public function array(): array
    {
        $transactions = Transaction::query()
            ->with(['customer', 'creator', 'payments'])
            ->where('status', 'paid')
            ->whereBetween(DB::raw('DATE(transaction_date)'), [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->latest('transaction_date')
            ->get();

        $rows = [
            ['Nomor Transaksi', 'Tanggal', 'Pelanggan', 'Kasir', 'Subtotal', 'Diskon', 'Total', 'Metode Pembayaran'],
        ];

        foreach ($transactions as $transaction) {
            $rows[] = [
                $transaction->transaction_number,
                $transaction->transaction_date,
                $transaction->customer_name ?: optional($transaction->customer)->name ?: 'Umum',
                optional($transaction->creator)->name ?? '-',
                (float) $transaction->subtotal,
                (float) $transaction->discount_amount,
                (float) $transaction->total_amount,
                $transaction->payments->pluck('payment_method')->unique()->implode(', '),
            ];
        }

        return $rows;
    }
    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        // Header tabel
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '3B2A23'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
                'wrapText' => true,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(30);

        // Format nominal Rupiah
        if ($lastRow >= 2) {
            $sheet->getStyle("E2:G{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');

            $sheet->getStyle("A1:H{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color' => ['rgb' => 'D6C8B8'],
                    ],
                ],
            ]);
        }

        // Kunci header saat scroll
        $sheet->freezePane('A2');

        // Filter tabel
        $sheet->setAutoFilter("A1:H{$lastRow}");

        return [];
    }
}

class RevenuePaymentsSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function title(): string
    {
        return 'Rincian Penerimaan';
    }

    public function array(): array
    {
        $rows = [
            ['Jenis Penerimaan', 'Tanggal Pembayaran', 'Nomor Referensi', 'Metode Pembayaran', 'Jumlah'],
        ];

        $bookingPayments = BookingPayment::query()
            ->with('booking')
            ->whereBetween(DB::raw('DATE(paid_at)'), [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->orderBy('paid_at')
            ->get();

        foreach ($bookingPayments as $payment) {
            $rows[] = [
                'DP Booking',
                $payment->paid_at,
                optional($payment->booking)->booking_code ?? '-',
                $payment->payment_method,
                (float) $payment->amount,
            ];
        }

        $posPayments = TransactionPayment::query()
            ->with('transaction')
            ->whereBetween(DB::raw('DATE(paid_at)'), [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->whereHas('transaction', fn ($q) => $q->where('status', 'paid'))
            ->orderBy('paid_at')
            ->get();

        foreach ($posPayments as $payment) {
            $rows[] = [
                'Pembayaran POS',
                $payment->paid_at,
                optional($payment->transaction)->transaction_number ?? '-',
                $payment->payment_method,
                (float) $payment->amount,
            ];
        }

        return $rows;
    }
    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        // Header tabel
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '3B2A23'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
                'wrapText' => true,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(30);

        if ($lastRow >= 2) {
            // Format Rupiah
            $sheet->getStyle("E2:E{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');

            // Border tabel
            $sheet->getStyle("A1:E{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color' => ['rgb' => 'D6C8B8'],
                    ],
                ],
            ]);
        }

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:E{$lastRow}");

        return [];
    }
}
