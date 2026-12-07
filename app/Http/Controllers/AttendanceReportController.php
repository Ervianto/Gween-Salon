<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeWorkSchedule;
use Illuminate\Http\Request;
use App\Exports\AttendanceReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AttendanceReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'employee_id' => ['nullable', 'exists:employees,id'],
        ]);

        $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
        $dateTo = $validated['date_to'] ?? now()->endOfMonth()->toDateString();
        $employeeId = $validated['employee_id'] ?? null;

        // AMBIL JADWAL KERJA BESERTA ABSENSINYA
        $schedules = EmployeeWorkSchedule::with([
                'employee.user',
                'workShift',
                'attendance',
            ])
            ->whereBetween('schedule_date', [$dateFrom, $dateTo])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->orderBy('schedule_date')
            ->get();

        // SIAPKAN DATA LAPORAN DARI JADWAL
        $rows = collect();

        foreach ($schedules as $schedule) {
            $attendance = $schedule->attendance;

            $rows->push([
                'date' => $schedule->schedule_date,
                'employee' => $schedule->employee,
                'schedule' => $schedule,
                'attendance' => $attendance,
                'status' => $attendance?->status,
                'check_in_at' => $attendance?->check_in_at,
                'check_out_at' => $attendance?->check_out_at,
            ]);
        }

        // AMBIL ABSENSI YANG TIDAK TERHUBUNG DENGAN JADWAL
        $otherAttendances = Attendance::with([
                'employee.user',
                'schedule.workShift',
            ])
            ->whereNull('employee_work_schedule_id')
            ->whereBetween('attendance_date', [$dateFrom, $dateTo])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->get();

        foreach ($otherAttendances as $attendance) {
            $rows->push([
                'date' => $attendance->attendance_date,
                'employee' => $attendance->employee,
                'schedule' => null,
                'attendance' => $attendance,
                'status' => $attendance->status,
                'check_in_at' => $attendance->check_in_at,
                'check_out_at' => $attendance->check_out_at,
            ]);
        }

        // URUTKAN BERDASARKAN TANGGAL DAN KODE KARYAWAN
        $rows = $rows->sortBy([
            ['date', 'asc'],
            ['employee.employee_code', 'asc'],
        ])->values();

        // HITUNG REKAP ABSENSI
        $totalScheduled = $schedules->count();

        $summary = [
            'total_scheduled' => $totalScheduled,
            'present' => $rows->where('status', 'present')->count(),
            'late' => $rows->where('status', 'late')->count(),
            'permission' => $rows->where('status', 'permission')->count(),
            'sick' => $rows->where('status', 'sick')->count(),
            'leave' => $rows->where('status', 'leave')->count(),
            'absent' => $rows->where('status', 'absent')->count(),
            'no_record' => $rows->filter(function ($row) {
                return $row['status'] === null;
            })->count(),
        ];

        $summary['attended'] = $summary['present'] + $summary['late'];

        $summary['attendance_percentage'] = $totalScheduled > 0
            ? round(($summary['attended'] / $totalScheduled) * 100, 2)
            : 0;

        // DAFTAR KARYAWAN UNTUK FILTER
        $employees = Employee::with('user')
            ->orderBy('employee_code')
            ->get();

        return view('reports.attendance.index', compact(
            'dateFrom',
            'dateTo',
            'employeeId',
            'employees',
            'rows',
            'summary'
        ));
    }

    public function exportExcel(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'employee_id' => ['nullable', 'exists:employees,id'],
        ]);

        $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
        $dateTo = $validated['date_to'] ?? now()->endOfMonth()->toDateString();
        $employeeId = $validated['employee_id'] ?? null;

        $schedules = \App\Models\EmployeeWorkSchedule::with([
                'employee.user',
                'workShift',
                'attendance',
            ])
            ->whereBetween('schedule_date', [$dateFrom, $dateTo])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->orderBy('schedule_date')
            ->get();

        $rows = collect();

        foreach ($schedules as $schedule) {
            $attendance = $schedule->attendance;

            $rows->push([
                'date' => $schedule->schedule_date,
                'employee' => $schedule->employee,
                'schedule' => $schedule,
                'attendance' => $attendance,
                'status' => $attendance?->status,
                'check_in_at' => $attendance?->check_in_at,
                'check_out_at' => $attendance?->check_out_at,
            ]);
        }

        $otherAttendances = \App\Models\Attendance::with([
                'employee.user',
                'schedule.workShift',
            ])
            ->whereNull('employee_work_schedule_id')
            ->whereBetween('attendance_date', [$dateFrom, $dateTo])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->get();

        foreach ($otherAttendances as $attendance) {
            $rows->push([
                'date' => $attendance->attendance_date,
                'employee' => $attendance->employee,
                'schedule' => null,
                'attendance' => $attendance,
                'status' => $attendance->status,
                'check_in_at' => $attendance->check_in_at,
                'check_out_at' => $attendance->check_out_at,
            ]);
        }

        $rows = $rows->sortBy([
            ['date', 'asc'],
            ['employee.employee_code', 'asc'],
        ])->values();

        $totalScheduled = $schedules->count();

        $summary = [
            'total_scheduled' => $totalScheduled,
            'present' => $rows->where('status', 'present')->count(),
            'late' => $rows->where('status', 'late')->count(),
            'permission' => $rows->where('status', 'permission')->count(),
            'sick' => $rows->where('status', 'sick')->count(),
            'leave' => $rows->where('status', 'leave')->count(),
            'absent' => $rows->where('status', 'absent')->count(),
            'no_record' => $rows->filter(function ($row) {
                return $row['status'] === null;
            })->count(),
        ];

        $summary['attended'] = $summary['present'] + $summary['late'];

        $summary['attendance_percentage'] = $totalScheduled > 0
            ? round(($summary['attended'] / $totalScheduled) * 100, 2)
            : 0;

        $filename = 'Laporan-Absensi-' . $dateFrom . '-sampai-' . $dateTo . '.xlsx';

        return Excel::download(
            new AttendanceReportExport($summary, $rows, $dateFrom, $dateTo),
            $filename
        );
    }

    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'employee_id' => ['nullable', 'exists:employees,id'],
        ]);

        $dateFrom = $validated['date_from'] ?? now()->startOfMonth()->toDateString();
        $dateTo = $validated['date_to'] ?? now()->endOfMonth()->toDateString();
        $employeeId = $validated['employee_id'] ?? null;

        $schedules = \App\Models\EmployeeWorkSchedule::with([
                'employee.user',
                'workShift',
                'attendance',
            ])
            ->whereBetween('schedule_date', [$dateFrom, $dateTo])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->orderBy('schedule_date')
            ->get();

        $rows = collect();

        foreach ($schedules as $schedule) {
            $attendance = $schedule->attendance;

            $rows->push([
                'date' => $schedule->schedule_date,
                'employee' => $schedule->employee,
                'schedule' => $schedule,
                'attendance' => $attendance,
                'status' => $attendance?->status,
                'check_in_at' => $attendance?->check_in_at,
                'check_out_at' => $attendance?->check_out_at,
            ]);
        }

        $otherAttendances = \App\Models\Attendance::with([
                'employee.user',
                'schedule.workShift',
            ])
            ->whereNull('employee_work_schedule_id')
            ->whereBetween('attendance_date', [$dateFrom, $dateTo])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->get();

        foreach ($otherAttendances as $attendance) {
            $rows->push([
                'date' => $attendance->attendance_date,
                'employee' => $attendance->employee,
                'schedule' => null,
                'attendance' => $attendance,
                'status' => $attendance->status,
                'check_in_at' => $attendance->check_in_at,
                'check_out_at' => $attendance->check_out_at,
            ]);
        }

        $rows = $rows->sortBy([
            ['date', 'asc'],
            ['employee.employee_code', 'asc'],
        ])->values();

        $totalScheduled = $schedules->count();

        $summary = [
            'total_scheduled' => $totalScheduled,
            'present' => $rows->where('status', 'present')->count(),
            'late' => $rows->where('status', 'late')->count(),
            'permission' => $rows->where('status', 'permission')->count(),
            'sick' => $rows->where('status', 'sick')->count(),
            'leave' => $rows->where('status', 'leave')->count(),
            'absent' => $rows->where('status', 'absent')->count(),
            'no_record' => $rows->filter(fn($row) => $row['status'] === null)->count(),
        ];

        $summary['attended'] = $summary['present'] + $summary['late'];

        $summary['attendance_percentage'] = $totalScheduled > 0
            ? round(($summary['attended'] / $totalScheduled) * 100, 2)
            : 0;

        $pdf = Pdf::loadView('reports.attendance.pdf', compact(
            'dateFrom',
            'dateTo',
            'rows',
            'summary'
        ))->setPaper('a4', 'landscape');

        $filename = 'Laporan-Absensi-' . $dateFrom . '-sampai-' . $dateTo . '.pdf';

        return $pdf->download($filename);
    }
}