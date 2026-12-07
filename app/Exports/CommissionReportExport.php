<?php

namespace App\Exports;

use App\Models\StylistCommission;
use App\Models\StylistCommissionPayout;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CommissionReportExport implements WithMultipleSheets
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo,
        protected ?int $employeeId = null,
        protected ?string $status = null
    ) {}

    public function sheets(): array
    {
        return [
            new CommissionSummarySheet(
                $this->dateFrom,
                $this->dateTo,
                $this->employeeId,
                $this->status
            ),

            new CommissionDetailsSheet(
                $this->dateFrom,
                $this->dateTo,
                $this->employeeId,
                $this->status
            ),

            new CommissionPayoutsSheet(
                $this->dateFrom,
                $this->dateTo,
                $this->employeeId
            ),
        ];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 1: RINGKASAN KOMISI
|--------------------------------------------------------------------------
*/

class CommissionSummarySheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo,
        protected ?int $employeeId = null,
        protected ?string $status = null
    ) {}

    public function title(): string
    {
        return 'Ringkasan Komisi';
    }

    
    private function query(): Builder
    {
        return StylistCommission::query()
            ->with('employee.user', 'transaction')
            ->whereHas('transaction', function ($query) {
                $query->whereBetween('transaction_date', [
                    $this->dateFrom . ' 00:00:00',
                    $this->dateTo . ' 23:59:59',
                ]);
            })
            ->when($this->employeeId, function ($query) {
                $query->where('employee_id', $this->employeeId);
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            });
    }


    public function array(): array
    {
        $commissions = $this->query()->get();

        $totalCommission = $commissions->sum('commission_amount');

        $paidCommission = $commissions
            ->where('status', 'paid')
            ->sum('commission_amount');

        $unpaidCommission = $commissions
            ->where('status', 'unpaid')
            ->sum('commission_amount');

        $totalStylists = $commissions
            ->pluck('employee_id')
            ->unique()
            ->count();

        $rows = [
            ['GWEEN HAIR & BEAUTY STUDIO'],
            ['LAPORAN KOMISI STYLIST'],
            ['Periode', $this->dateFrom . ' s.d. ' . $this->dateTo],
            [],
            ['RINGKASAN KOMISI'],
            ['Keterangan', 'Jumlah'],
            ['Jumlah Stylist', $totalStylists],
            ['Total Komisi', (float) $totalCommission],
            ['Komisi Sudah Dibayar', (float) $paidCommission],
            ['Komisi Belum Dibayar', (float) $unpaidCommission],
            [],
            ['RINCIAN KOMISI PER STYLIST'],
            ['Nama Stylist', 'Jumlah Transaksi Layanan', 'Total Komisi'],
        ];

        $summaries = $commissions
            ->groupBy('employee_id');

        foreach ($summaries as $employeeCommissions) {
            $employee = $employeeCommissions->first()->employee;

            $name = $employee?->name
                ?? $employee?->user?->name
                ?? 'Stylist tidak diketahui';

            $rows[] = [
                $name,
                $employeeCommissions->count(),
                (float) $employeeCommissions->sum('commission_amount'),
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->mergeCells('A1:C1');
        $sheet->mergeCells('A2:C2');
        $sheet->mergeCells('A3:C3');
        $sheet->mergeCells('A5:C5');
        $sheet->mergeCells('A12:C12');

        $sheet->getStyle('A1:C1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '3B2A23'],
            ],
            'alignment' => ['horizontal' => 'center'],
        ]);

        $sheet->getStyle('A2:C2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 13,
                'color' => ['rgb' => 'A88769'],
            ],
            'alignment' => ['horizontal' => 'center'],
        ]);

        $sheet->getStyle('A3:C3')->getAlignment()
            ->setHorizontal('center');

        foreach ([5, 12] as $row) {
            $sheet->getStyle("A{$row}:C{$row}")->applyFromArray([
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

        $sheet->getStyle('A6:B6')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => 'A88769'],
            ],
        ]);

        $sheet->getStyle('A13:C13')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => 'A88769'],
            ],
        ]);

        $sheet->getStyle('B8:B10')->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle('C14:C' . $sheet->getHighestRow())
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->getStyle('A5:C' . $sheet->getHighestRow())
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color' => ['rgb' => 'D6C8B8'],
                    ],
                ],
            ]);

        $sheet->freezePane('A6');

        return [];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 2: RINCIAN KOMISI
|--------------------------------------------------------------------------
*/

class CommissionDetailsSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo,
        protected ?int $employeeId = null,
        protected ?string $status = null
    ) {}

    public function title(): string
    {
        return 'Rincian Komisi';
    }

    public function array(): array
    {
        $commissions = StylistCommission::query()
            ->with([
                'employee.user',
                'transaction',
                'transactionItem',
            ])
            ->whereHas('transaction', function ($query) {
                $query->whereBetween('transaction_date', [
                    $this->dateFrom . ' 00:00:00',
                    $this->dateTo . ' 23:59:59',
                ]);
            })
            ->when($this->employeeId, function ($query) {
                $query->where('employee_id', $this->employeeId);
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->get();

        $rows = [
            [
                'Tanggal',
                'Nomor Transaksi',
                'Nama Layanan',
                'Nama Stylist',
                'Dasar Komisi',
                'Persentase',
                'Jumlah Komisi',
                'Status',
                'Tanggal Dibayar',
            ],
        ];

        foreach ($commissions as $commission) {
            $employee = $commission->employee;

            $employeeName = $employee?->name
                ?? $employee?->user?->name
                ?? 'Stylist tidak diketahui';

            $rows[] = [
                $commission->transaction?->transaction_date?->format('d/m/Y H:i'),
                $commission->transaction?->transaction_number ?? '-',
                $commission->transactionItem?->item_name ?? '-',
                $employeeName,
                (float) $commission->commission_base,
                (float) $commission->commission_rate,
                (float) $commission->commission_amount,
                $commission->status === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar',
                $commission->paid_at?->format('d/m/Y H:i') ?? '-',
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:I1')->applyFromArray([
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
            $sheet->getStyle("E2:E{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');

            $sheet->getStyle("G2:G{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');

            $sheet->getStyle("F2:F{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('0.00"%"');

            $sheet->getStyle("A1:I{$lastRow}")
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
        $sheet->setAutoFilter("A1:I{$lastRow}");

        return [];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 3: RIWAYAT PEMBAYARAN KOMISI
|--------------------------------------------------------------------------
*/

class CommissionPayoutsSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected string $dateFrom,
        protected string $dateTo,
        protected ?int $employeeId = null
    ) {}

    public function title(): string
    {
        return 'Riwayat Pembayaran';
    }

    public function array(): array
    {
        $payouts = StylistCommissionPayout::query()
            ->with([
                'employee.user',
                'processor',
            ])
            ->whereBetween('paid_at', [
                $this->dateFrom . ' 00:00:00',
                $this->dateTo . ' 23:59:59',
            ])
            ->when($this->employeeId, function ($query) {
                $query->where('employee_id', $this->employeeId);
            })
            ->latest('paid_at')
            ->get();

        $rows = [
            [
                'Nomor Pembayaran',
                'Tanggal Pembayaran',
                'Nama Stylist',
                'Metode Pembayaran',
                'Total Pembayaran',
                'Diproses Oleh',
                'Catatan',
            ],
        ];

        foreach ($payouts as $payout) {
            $employee = $payout->employee;

            $employeeName = $employee?->name
                ?? $employee?->user?->name
                ?? 'Stylist tidak diketahui';

            $rows[] = [
                $payout->payout_number,
                $payout->paid_at?->format('d/m/Y H:i'),
                $employeeName,
                strtoupper($payout->payment_method),
                (float) $payout->total_amount,
                $payout->processor?->name ?? '-',
                $payout->notes ?? '-',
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
            $sheet->getStyle("E2:E{$lastRow}")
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
