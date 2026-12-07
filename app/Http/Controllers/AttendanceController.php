<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\EmployeeWorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\AttendanceAudit;
use App\Models\Employee;

class AttendanceController extends Controller
{
    /**
     * Menampilkan halaman absensi pribadi karyawan.
     */
    public function index()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            abort(403, 'Akun ini tidak terhubung dengan data karyawan.');
        }

        $today = today()->toDateString();

        $schedule = EmployeeWorkSchedule::with('workShift')
            ->where('employee_id', $employee->id)
            ->whereDate('schedule_date', $today)
            ->first();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $today)
            ->first();

        return view('attendance.self.index', compact(
            'employee',
            'schedule',
            'attendance'
        ));
    }

    /**
     * Karyawan melakukan check-in.
     */
    public function checkIn()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            abort(403, 'Akun ini tidak terhubung dengan data karyawan.');
        }

        $today = today()->toDateString();

        $schedule = EmployeeWorkSchedule::with('workShift')
            ->where('employee_id', $employee->id)
            ->whereDate('schedule_date', $today)
            ->first();

        if (!$schedule) {
            return back()->with(
                'error',
                'Anda belum memiliki jadwal shift untuk hari ini. Hubungi Owner.'
            );
        }

        $now = now();

        DB::transaction(function () use ($employee, $schedule, $today, $now) {
            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if ($attendance && $attendance->check_in_at) {
                throw ValidationException::withMessages([
                    'attendance' => 'Anda sudah melakukan check-in hari ini.',
                ]);
            }

            if ($attendance && in_array($attendance->status, [
                'permission',
                'sick',
                'leave',
                'absent',
            ])) {
                throw ValidationException::withMessages([
                    'attendance' => 'Status kehadiran Anda sudah ditentukan. Hubungi Owner.',
                ]);
            }

            $shiftStart = Carbon::parse(
                $today . ' ' . $schedule->workShift->start_time
            );

            $status = $now->gt($shiftStart) ? 'late' : 'present';

            if (!$attendance) {
                $attendance = new Attendance();

                $attendance->employee_id = $employee->id;
                $attendance->attendance_date = $today;
            }

            $attendance->employee_work_schedule_id = $schedule->id;
            $attendance->check_in_at = $now;
            $attendance->status = $status;
            $attendance->save();
        });

        return redirect()
            ->route('attendance.self.index')
            ->with('success', 'Check-in berhasil dicatat.');
    }

    /**
     * Karyawan melakukan check-out.
     */
    public function checkOut()
    {
        $employee = auth()->user()->employee;

        if (!$employee) {
            abort(403, 'Akun ini tidak terhubung dengan data karyawan.');
        }

        $today = today()->toDateString();

        $attendance = DB::transaction(function () use ($employee, $today) {
            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if (!$attendance || !$attendance->check_in_at) {
                throw ValidationException::withMessages([
                    'attendance' => 'Anda belum melakukan check-in.',
                ]);
            }

            if ($attendance->check_out_at) {
                throw ValidationException::withMessages([
                    'attendance' => 'Anda sudah melakukan check-out hari ini.',
                ]);
            }

            $attendance->check_out_at = now();
            $attendance->save();

            return $attendance;
        });

        return redirect()
            ->route('attendance.self.index')
            ->with('success', 'Check-out berhasil dicatat.');
    }

    /**
     * Monitoring absensi seluruh karyawan khusus Owner.
     */
    public function adminIndex(Request $request)
    {
        $request->validate([
            'date' => ['nullable', 'date'],
            'employee_id' => ['nullable', 'exists:employees,id'],
        ]);

        $date = $request->input('date', today()->toDateString());
        $employeeId = $request->input('employee_id');

        // Jadwal karyawan beserta data absensinya.
        $schedules = EmployeeWorkSchedule::with([
            'employee.user',
            'workShift',
            'attendance',
        ])
            ->whereDate('schedule_date', $date)
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->orderBy('work_shift_id')
            ->orderBy('employee_id')
            ->get();

        // Absensi yang tidak memiliki jadwal shift.
        $otherAttendances = Attendance::with([
            'employee.user',
            'schedule.workShift',
            'correctedBy',
        ])
            ->whereDate('attendance_date', $date)
            ->whereNull('employee_work_schedule_id')
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->get();

        $employees = Employee::with('user')
            ->where('status', 'active')
            ->orderBy('employee_code')
            ->get();

        return view('attendance.admin.index', compact(
            'date',
            'employeeId',
            'schedules',
            'otherAttendances',
            'employees'
        ));
    }


    /**
     * Owner melakukan koreksi absensi.
     */
    public function correct(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'status' => [
                'required',
                'in:present,late,permission,sick,leave,absent',
            ],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $attendance) {

            $attendance = Attendance::whereKey($attendance->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldValues = [
                'check_in_at' => $attendance->check_in_at?->format('Y-m-d H:i:s'),
                'check_out_at' => $attendance->check_out_at?->format('Y-m-d H:i:s'),
                'status' => $attendance->status,
            ];

            $date = $attendance->attendance_date->toDateString();

            $attendance->check_in_at = !empty($validated['check_in'])
                ? Carbon::parse($date . ' ' . $validated['check_in'])
                : null;

            $attendance->check_out_at = !empty($validated['check_out'])
                ? Carbon::parse($date . ' ' . $validated['check_out'])
                : null;

            $attendance->status = $validated['status'];
            $attendance->correction_reason = $validated['reason'];
            $attendance->corrected_by = auth()->id();
            $attendance->corrected_at = now();

            $attendance->save();

            $newValues = [
                'check_in_at' => $attendance->check_in_at?->format('Y-m-d H:i:s'),
                'check_out_at' => $attendance->check_out_at?->format('Y-m-d H:i:s'),
                'status' => $attendance->status,
            ];

            AttendanceAudit::create([
                'attendance_id' => $attendance->id,
                'changed_by' => auth()->id(),
                'action' => 'owner_correction',
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'reason' => $validated['reason'],
            ]);
        });

        return redirect()
            ->route('attendance.admin.index', [
                'date' => $attendance->attendance_date->toDateString(),
            ])
            ->with('success', 'Koreksi absensi berhasil disimpan.');
    }

    /**
     * Owner mencatat status kehadiran tanpa check-in karyawan.
     */
    public function storeOwnerAttendance(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => [
                'required',
                'exists:employee_work_schedules,id',
            ],
            'status' => [
                'required',
                'in:permission,sick,leave,absent',
            ],
            'reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $schedule = EmployeeWorkSchedule::whereKey(
                $validated['schedule_id']
            )
                ->lockForUpdate()
                ->firstOrFail();

            $existingAttendance = Attendance::where(
                'employee_id',
                $schedule->employee_id
            )
                ->whereDate('attendance_date', $schedule->schedule_date)
                ->lockForUpdate()
                ->first();

            if ($existingAttendance) {
                throw ValidationException::withMessages([
                    'attendance' => 'Data absensi karyawan ini sudah tersedia. Gunakan fitur koreksi.',
                ]);
            }

            $attendance = Attendance::create([
                'employee_id' => $schedule->employee_id,
                'employee_work_schedule_id' => $schedule->id,
                'attendance_date' => $schedule->schedule_date->toDateString(),
                'status' => $validated['status'],
                'correction_reason' => $validated['reason'],
                'corrected_by' => auth()->id(),
                'corrected_at' => now(),
            ]);

            AttendanceAudit::create([
                'attendance_id' => $attendance->id,
                'changed_by' => auth()->id(),
                'action' => 'owner_create_attendance',
                'old_values' => null,
                'new_values' => [
                    'check_in_at' => null,
                    'check_out_at' => null,
                    'status' => $validated['status'],
                ],
                'reason' => $validated['reason'],
            ]);
        });

        return redirect()
            ->route('attendance.admin.index', [
                'date' => EmployeeWorkSchedule::findOrFail(
                    $validated['schedule_id']
                )->schedule_date->toDateString(),
            ])
            ->with('success', 'Status kehadiran karyawan berhasil dicatat.');
    }
}
