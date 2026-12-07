<?php

namespace App\Http\Controllers;

use App\Models\AttendanceAudit;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceAuditController extends Controller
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

        $audits = AttendanceAudit::with([
            'attendance.employee.user',
            'changedBy',
        ])
            ->whereBetween('created_at', [
                $dateFrom . ' 00:00:00',
                $dateTo . ' 23:59:59',
            ])
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->whereHas('attendance', function ($attendanceQuery) use ($employeeId) {
                    $attendanceQuery->where('employee_id', $employeeId);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $employees = Employee::with('user')
            ->orderBy('employee_code')
            ->get();

        return view('attendance.admin.audits', compact(
            'audits',
            'employees',
            'dateFrom',
            'dateTo',
            'employeeId'
        ));
    }
}