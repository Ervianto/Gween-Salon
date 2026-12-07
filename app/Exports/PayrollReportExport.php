<?php

namespace App\Exports;

use App\Models\Payroll;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollReportExport implements WithMultipleSheets
{
    public function __construct(
        protected ?string $dateFrom = null,
        protected ?string $dateTo = null,
        protected ?string $status = null
    ) {}

    private function query()
    {
        return Payroll::query()
            ->with([
                'items.employee.user',
                'items.payments.paidBy',
                'items.components',
            ])
            ->when($this->dateFrom, fn ($q) =>
                $q->whereDate('date_from', '>=', $this->dateFrom)
            )
            ->when($this->dateTo, fn ($q) =>
                $q->whereDate('date_to', '<=', $this->dateTo)
            )
            ->when($this->status, fn ($q) =>
                $q->where('status', $this->status)
            )
            ->orderBy('date_from')
            ->get();
    }

    public function sheets(): array
    {
        $payrolls = $this->query();

        return [
            new PayrollSummarySheet($payrolls),
            new PayrollDetailsSheet($payrolls),
            new PayrollPaymentsSheet($payrolls),
        ];
    }
}

class PayrollSummarySheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(protected $payrolls) {}

    public function title(): string
    {
        return 'Ringkasan Payroll';
    }

    public function array(): array
    {
        $items = $this->payrolls->flatMap(fn ($payroll) => $payroll->items);

        $paid = $items->sum(fn ($item) =>
            $item->payments->sum('amount')
        );

        return [
            ['GWEEN BEAUTY SALON'],
            ['LAPORAN PENGGAJIAN'],
            ['Jumlah Payroll', $this->payrolls->count()],
            ['Jumlah Data Pegawai', $items->count()],
            [],
            ['Keterangan', 'Jumlah'],
            ['Gaji Pokok', (float) $items->sum('basic_salary')],
            ['Komisi', (float) $items->sum('commission_amount')],
            ['Tunjangan', (float) $items->sum('allowances')],
            ['Bonus', (float) $items->sum('bonuses')],
            ['Total Potongan', (float) $items->sum('total_deductions')],
            ['Gaji Bersih', (float) $items->sum('net_salary')],
            ['Sudah Dibayar', (float) $paid],
            ['Sisa Pembayaran', (float) ($items->sum('net_salary') - $paid)],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->mergeCells('A1:B1');
        $sheet->mergeCells('A2:B2');

        $sheet->getStyle('A1:A2')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFont()->setSize(16);
        $sheet->getStyle('A6:B6')->getFont()->setBold(true);

        $sheet->getStyle('B7:B14')
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        $sheet->freezePane('A6');

        return [];
    }
}

class PayrollDetailsSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(protected $payrolls) {}

    public function title(): string
    {
        return 'Rincian Payroll';
    }

    public function array(): array
    {
        $rows = [[
            'Nomor Payroll',
            'Periode',
            'Status',
            'Kode Pegawai',
            'Nama Pegawai',
            'Gaji Pokok',
            'Komisi',
            'Tunjangan',
            'Bonus',
            'Potongan',
            'Gaji Bersih',
            'Sudah Dibayar',
            'Sisa',
        ]];

        foreach ($this->payrolls as $payroll) {
            foreach ($payroll->items as $item) {
                $paid = $item->payments->sum('amount');
                $employee = $item->employee;

                $rows[] = [
                    $payroll->payroll_number,
                    $payroll->period_name,
                    strtoupper($payroll->status),
                    $employee?->employee_code ?? '-',
                    $employee?->user?->name ?? '-',
                    (float) $item->basic_salary,
                    (float) $item->commission_amount,
                    (float) $item->allowances,
                    (float) $item->bonuses,
                    (float) $item->total_deductions,
                    (float) $item->net_salary,
                    (float) $paid,
                    (float) ($item->net_salary - $paid),
                ];
            }
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:M1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '3B2A23'],
            ],
            'alignment' => ['horizontal' => 'center', 'wrapText' => true],
        ]);

        if ($lastRow >= 2) {
            $sheet->getStyle("F2:M{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');
        }

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:M{$lastRow}");

        return [];
    }
}

class PayrollPaymentsSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(protected $payrolls) {}

    public function title(): string
    {
        return 'Riwayat Pembayaran';
    }

    public function array(): array
    {
        $rows = [[
            'Nomor Payroll',
            'Nomor Pembayaran',
            'Tanggal Pembayaran',
            'Kode Pegawai',
            'Nama Pegawai',
            'Metode',
            'Referensi',
            'Jumlah',
            'Catatan',
            'Dibayar Oleh',
        ]];

        foreach ($this->payrolls as $payroll) {
            foreach ($payroll->items as $item) {
                foreach ($item->payments as $payment) {
                    $employee = $item->employee;

                    $rows[] = [
                        $payroll->payroll_number,
                        $payment->payment_number,
                        $payment->payment_date?->format('d/m/Y'),
                        $employee?->employee_code ?? '-',
                        $employee?->user?->name ?? '-',
                        strtoupper($payment->payment_method),
                        $payment->reference_number ?? '-',
                        (float) $payment->amount,
                        $payment->notes ?? '-',
                        $payment->paidBy?->name ?? '-',
                    ];
                }
            }
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '3B2A23'],
            ],
            'alignment' => ['horizontal' => 'center', 'wrapText' => true],
        ]);

        if ($lastRow >= 2) {
            $sheet->getStyle("H2:H{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');
        }

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:J{$lastRow}");

        return [];
    }
}
