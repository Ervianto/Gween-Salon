<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeWorkSchedule;
use App\Models\WorkShift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class WorkScheduleController extends Controller
{
    /**
     * Menampilkan jadwal shift karyawan.
     */
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $schedules = EmployeeWorkSchedule::with([
            'employee',
            'workShift',
            'assignedBy',
        ])
            ->whereDate('schedule_date', $date)
            ->orderBy('work_shift_id')
            ->orderBy('employee_id')
            ->get();

        $employees = Employee::where('status', 'active')
            ->orderBy('employee_code')
            ->get();

        $shifts = WorkShift::where('is_active', true)
            ->orderBy('start_time')
            ->get();

        return view('attendance.schedules.index', compact(
            'date',
            'schedules',
            'employees',
            'shifts'
        ));
    }

    /**
     * Menyimpan jadwal shift karyawan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'exists:employees,id',
            ],
            'work_shift_id' => [
                'required',
                'exists:work_shifts,id',
            ],
            'schedule_date' => [
                'required',
                'date',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $employee = Employee::where('status', 'active')
            ->findOrFail($validated['employee_id']);

        $shift = WorkShift::where('is_active', true)
            ->findOrFail($validated['work_shift_id']);

        EmployeeWorkSchedule::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'schedule_date' => $validated['schedule_date'],
            ],
            [
                'work_shift_id' => $shift->id,
                'assigned_by' => Auth::id(),
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return redirect()
            ->route('attendance.schedules.index', [
                'date' => $validated['schedule_date'],
            ])
            ->with('success', 'Jadwal shift karyawan berhasil disimpan.');
    }

    /**
     * Menghapus jadwal shift.
     */
    public function destroy(EmployeeWorkSchedule $schedule)
    {
        // Jadwal yang sudah memiliki absensi tidak boleh dihapus.
        if ($schedule->attendance()->exists()) {
            return back()->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah memiliki data absensi.'
            );
        }

        $date = $schedule->schedule_date->toDateString();

        $schedule->delete();

        return redirect()
            ->route('attendance.schedules.index', [
                'date' => $date,
            ])
            ->with('success', 'Jadwal shift berhasil dihapus.');
    }
}
