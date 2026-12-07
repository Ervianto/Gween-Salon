<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceReportExport implements WithMultipleSheets
{
    protected $summary;
    protected $rows;
    protected $dateFrom;
    protected $dateTo;

    public function __construct($summary, $rows, $dateFrom, $dateTo)
    {
        $this->summary = $summary;
        $this->rows = $rows;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function sheets(): array
    {
        return [
            new AttendanceSummarySheet($this->summary, $this->dateFrom, $this->dateTo),
            new AttendanceEmployeeSheet($this->rows),
            new AttendanceDetailSheet($this->rows),
        ];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 1: RINGKASAN ABSENSI
|--------------------------------------------------------------------------
*/

class AttendanceSummarySheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    protected $summary;
    protected $dateFrom;
    protected $dateTo;

    public function __construct($summary, $dateFrom, $dateTo)
    {
        $this->summary = $summary;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function title(): string
    {
        return 'Ringkasan Absensi';
    }

    public function array(): array
    {
        $summary = $this->summary;

        return [
            ['LAPORAN ABSENSI KARYAWAN GWEEN SALON'],
            ['Periode', Carbon::parse($this->dateFrom)->format('d-m-Y') . ' s.d. ' . Carbon::parse($this->dateTo)->format('d-m-Y')],
            [],
            ['Keterangan', 'Jumlah'],
            ['Total Jadwal Kerja', $summary['total_scheduled']],
            ['Hadir Tepat Waktu', $summary['present']],
            ['Terlambat', $summary['late']],
            ['Izin', $summary['permission']],
            ['Sakit', $summary['sick']],
            ['Cuti', $summary['leave']],
            ['Alpa', $summary['absent']],
            ['Belum Ada Catatan', $summary['no_record']],
            ['Total Hadir', $summary['attended']],
            ['Persentase Kehadiran', $summary['attendance_percentage'] . '%'],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
            ],
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '3B2A23'],
                ],
            ],
        ];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 2: REKAP ABSENSI PER KARYAWAN
|--------------------------------------------------------------------------
*/

class AttendanceEmployeeSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $rows;

    public function __construct($rows)
    {
        $this->rows = $rows;
    }

    public function title(): string
    {
        return 'Rekap per Karyawan';
    }

    public function headings(): array
    {
        return [
            'No.',
            'Kode Karyawan',
            'Nama Karyawan',
            'Total Jadwal',
            'Hadir',
            'Terlambat',
            'Izin',
            'Sakit',
            'Cuti',
            'Alpa',
            'Belum Ada Catatan',
            'Persentase Kehadiran',
        ];
    }

    public function array(): array
    {
        $grouped = $this->rows->groupBy(function ($row) {
            return $row['employee']->id;
        });

        $result = [];
        $no = 1;

        foreach ($grouped as $employeeRows) {
            $first = $employeeRows->first();
            $employee = $first['employee'];

            $scheduled = $employeeRows->filter(function ($row) {
                return $row['schedule'] !== null;
            })->count();

            $countStatus = function ($status) use ($employeeRows) {
                return $employeeRows->where('status', $status)->count();
            };

            $present = $countStatus('present');
            $late = $countStatus('late');
            $attended = $present + $late;

            $percentage = $scheduled > 0
                ? round(($attended / $scheduled) * 100, 2)
                : 0;

            $result[] = [
                $no++,
                $employee->employee_code,
                $employee->user->name ?? '-',
                $scheduled,
                $present,
                $late,
                $countStatus('permission'),
                $countStatus('sick'),
                $countStatus('leave'),
                $countStatus('absent'),
                $employeeRows->whereNull('status')->count(),
                $percentage . '%',
            ];
        }

        return $result;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '3B2A23'],
                ],
            ],
        ];
    }
}

/*
|--------------------------------------------------------------------------
| SHEET 3: RINCIAN ABSENSI HARIAN
|--------------------------------------------------------------------------
*/

class AttendanceDetailSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $rows;

    public function __construct($rows)
    {
        $this->rows = $rows;
    }

    public function title(): string
    {
        return 'Rincian Absensi Harian';
    }

    public function headings(): array
    {
        return [
            'No.',
            'Tanggal',
            'Kode Karyawan',
            'Nama Karyawan',
            'Shift',
            'Jam Mulai Shift',
            'Jam Akhir Shift',
            'Jam Masuk',
            'Jam Pulang',
            'Status',
        ];
    }

    public function array(): array
    {
        $statusLabels = [
            'present' => 'Hadir',
            'late' => 'Terlambat',
            'permission' => 'Izin',
            'sick' => 'Sakit',
            'leave' => 'Cuti',
            'absent' => 'Alpa',
        ];

        $result = [];

        foreach ($this->rows->values() as $index => $row) {
            $employee = $row['employee'];
            $schedule = $row['schedule'];

            $result[] = [
                $index + 1,
                Carbon::parse($row['date'])->format('d-m-Y'),
                $employee->employee_code,
                $employee->user->name ?? '-',
                $schedule?->workShift?->name ?? '-',
                $schedule?->workShift?->start_time
                    ? substr($schedule->workShift->start_time, 0, 5)
                    : '-',
                $schedule?->workShift?->end_time
                    ? substr($schedule->workShift->end_time, 0, 5)
                    : '-',
                $row['check_in_at']?->format('H:i') ?? '-',
                $row['check_out_at']?->format('H:i') ?? '-',
                $statusLabels[$row['status']] ?? 'Belum Ada Catatan',
            ];
        }

        return $result;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '3B2A23'],
                ],
            ],
        ];
    }
}