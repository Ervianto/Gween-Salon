<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\StylistCommission;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Exports\ProfitLossReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ProfitLossReportExport implements WithMultipleSheets
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function sheets(): array
    {
        return [
            new ProfitLossSummarySheet($this->dateFrom, $this->dateTo),
            new ProfitLossExpensesSheet($this->dateFrom, $this->dateTo),
            new ProfitLossSalesSheet($this->dateFrom, $this->dateTo),
        ];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 1: RINGKASAN LABA RUGI
|--------------------------------------------------------------------------
*/

class ProfitLossSummarySheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function title(): string
    {
        return 'Ringkasan Laba Rugi';
    }

    public function array(): array
    {
        // TRANSAKSI
        $transactions = Transaction::query()
            ->where('status', 'paid')
            ->whereBetween(DB::raw('DATE(transaction_date)'), [
                $this->dateFrom,
                $this->dateTo,
            ]);

        $totalTransactions = (clone $transactions)->count();

        $totalRevenue = (clone $transactions)->sum('total_amount');

        $totalDiscount = (clone $transactions)->sum('discount_amount');

        // ITEM TRANSAKSI
        $items = TransactionItem::query()
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid')
                    ->whereBetween(DB::raw('DATE(transaction_date)'), [
                        $this->dateFrom,
                        $this->dateTo,
                    ]);
            });

        // PENJUALAN LAYANAN
        $serviceRevenue = (clone $items)
            ->where('item_type', 'service')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        // PENJUALAN PRODUK
        $productRevenue = (clone $items)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(subtotal - discount_amount), 0) as total')
            ->value('total');

        // HPP PRODUK BERDASARKAN SNAPSHOT TRANSAKSI
        $productCost = (clone $items)
            ->where('item_type', 'product')
            ->selectRaw('COALESCE(SUM(unit_cost * quantity), 0) as total')
            ->value('total');

        // LABA KOTOR
        $grossProfit = $totalRevenue - $productCost;

        // KOMISI STYLIST
        $totalCommission = StylistCommission::query()
            ->whereBetween('created_at', [
                $this->dateFrom . ' 00:00:00',
                $this->dateTo . ' 23:59:59',
            ])
            ->sum('commission_amount');

        // BIAYA OPERASIONAL
        $expenses = Expense::query()
            ->whereBetween('expense_date', [
                $this->dateFrom,
                $this->dateTo,
            ]);

        $totalExpenses = (clone $expenses)->sum('amount');

        // LABA BERSIH
        $netProfit = $grossProfit - $totalCommission - $totalExpenses;

        $profitStatus = $netProfit >= 0 ? 'LABA' : 'RUGI';

        // RINCIAN BIAYA PER KATEGORI
        $expenseDetails = (clone $expenses)
            ->join(
                'expense_categories',
                'expenses.expense_category_id',
                '=',
                'expense_categories.id'
            )
            ->select(
                'expense_categories.name',
                DB::raw('SUM(expenses.amount) as total')
            )
            ->groupBy('expense_categories.name')
            ->orderBy('expense_categories.name')
            ->get();

        $rows = [
            ['GWEEN HAIR & BEAUTY STUDIO'],
            ['LAPORAN LABA RUGI'],
            ['Periode', $this->dateFrom . ' s.d. ' . $this->dateTo],
            [],
            ['RINGKASAN LABA RUGI'],
            ['Keterangan', 'Jumlah'],
            ['Jumlah Transaksi', $totalTransactions],
            ['Penjualan Layanan', (float) $serviceRevenue],
            ['Penjualan Produk', (float) $productRevenue],
            ['Total Diskon', (float) $totalDiscount],
            ['Total Pendapatan Penjualan', (float) $totalRevenue],
            ['Harga Pokok Penjualan (HPP)', (float) $productCost],
            ['LABA KOTOR', (float) $grossProfit],
            ['Komisi Stylist', (float) $totalCommission],
            ['Biaya Operasional', (float) $totalExpenses],
            ['LABA / RUGI BERSIH', (float) $netProfit],
            ['Status Keuangan', $profitStatus],
            [],
            ['RINCIAN BIAYA OPERASIONAL PER KATEGORI'],
            ['Kategori Pengeluaran', 'Jumlah'],
        ];

        foreach ($expenseDetails as $expense) {
            $rows[] = [
                $expense->name,
                (float) $expense->total,
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');
        $sheet->mergeCells('A3:B3');
        $sheet->mergeCells('A5:B5');
        $sheet->mergeCells('A19:B19');

        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '3B2A23'],
            ],
            'alignment' => ['horizontal' => 'center'],
        ]);

        $sheet->getStyle('A2:B2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 13,
                'color' => ['rgb' => 'A88769'],
            ],
            'alignment' => ['horizontal' => 'center'],
        ]);

        $sheet->getStyle('A3:B3')->getAlignment()
            ->setHorizontal('center');

        foreach ([5, 19] as $row) {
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

        foreach ([6, 20] as $row) {
            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'A88769'],
                ],
            ]);
        }

        // FORMAT RUPIAH
        $sheet->getStyle('B8:B16')
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $lastRow = $sheet->getHighestRow();

        if ($lastRow >= 21) {
            $sheet->getStyle("B21:B{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');
        }

        // PENEKANAN LABA KOTOR DAN LABA BERSIH
        foreach ([13, 16] as $row) {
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

/*
|--------------------------------------------------------------------------
| SHEET 2: RINCIAN PENGELUARAN
|--------------------------------------------------------------------------
*/

class ProfitLossExpensesSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function title(): string
    {
        return 'Rincian Pengeluaran';
    }

    public function array(): array
    {
        $expenses = Expense::query()
            ->with('category')
            ->whereBetween('expense_date', [
                $this->dateFrom,
                $this->dateTo,
            ])
            ->orderBy('expense_date')
            ->get();

        $rows = [
            [
                'Tanggal',
                'Nomor Pengeluaran',
                'Kategori',
                'Deskripsi',
                'Metode Pembayaran',
                'Nomor Referensi',
                'Jumlah',
            ],
        ];

        foreach ($expenses as $expense) {
            $rows[] = [
                $expense->expense_date?->format('d/m/Y')
                    ?? (string) $expense->expense_date,

                $expense->expense_number,

                $expense->category?->name ?? '-',

                $expense->description,

                strtoupper($expense->payment_method),

                $expense->reference_number ?? '-',

                (float) $expense->amount,
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:G1')->applyFromArray([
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

        $sheet->getRowDimension(1)->setRowHeight(32);

        if ($lastRow >= 2) {
            $sheet->getStyle("G2:G{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');

            $sheet->getStyle("A1:G{$lastRow}")
                ->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => 'D6C8B8'],
                        ],
                    ],
                ]);
        }

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:G{$lastRow}");

        return [];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 3: RINCIAN PENJUALAN
|--------------------------------------------------------------------------
*/

class ProfitLossSalesSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo
    ) {}

    public function title(): string
    {
        return 'Rincian Penjualan';
    }

    public function array(): array
    {
        $items = TransactionItem::query()
            ->with('transaction')
            ->whereHas('transaction', function ($query) {
                $query->where('status', 'paid')
                    ->whereBetween(DB::raw('DATE(transaction_date)'), [
                        $this->dateFrom,
                        $this->dateTo,
                    ]);
            })
            ->whereIn('item_type', ['service', 'product'])
            ->get();

        $rows = [
            [
                'Tanggal Transaksi',
                'Nomor Transaksi',
                'Jenis Item',
                'Nama Layanan / Produk',
                'Jumlah',
                'Harga Satuan',
                'HPP Satuan',
                'Subtotal',
                'Diskon',
                'Penjualan Bersih',
            ],
        ];

        foreach ($items as $item) {
            $rows[] = [
                $item->transaction?->transaction_date?->format('d/m/Y H:i')
                    ?? '-',

                $item->transaction?->transaction_number ?? '-',

                $item->item_type === 'service' ? 'Layanan' : 'Produk',

                $item->item_name,

                (float) $item->quantity,

                (float) $item->unit_price,

                (float) $item->unit_cost,

                (float) $item->subtotal,

                (float) $item->discount_amount,

                (float) ($item->subtotal - $item->discount_amount),
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:J1')->applyFromArray([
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

        $sheet->getRowDimension(1)->setRowHeight(35);

        if ($lastRow >= 2) {
            $sheet->getStyle("F2:J{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');

            $sheet->getStyle("A1:J{$lastRow}")
                ->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => 'D6C8B8'],
                        ],
                    ],
                ]);
        }

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:J{$lastRow}");

        return [];
    }
    
    public function exportExcel(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->endOfMonth()->toDateString();

        $fileName = 'Laporan-Laba-Rugi-Gween-Salon-'
            . $dateFrom . '-' . $dateTo . '.xlsx';

        return Excel::download(
            new ProfitLossReportExport($dateFrom, $dateTo),
            $fileName
        );
    }
}
