<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;


class EmployeeController extends Controller
{
    /**
     * Menampilkan daftar karyawan.
     */
    public function index()
    {
        $employees = Employee::with('user')
            ->latest()
            ->paginate(10);

        return view('employees.index', compact('employees'));
    }

    /**
     * Menampilkan form tambah karyawan.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Menyimpan karyawan sekaligus membuat akun login.
     * Kode karyawan dibuat otomatis oleh sistem.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'position' => [
                'required',
                Rule::in(['Kasir', 'Stylist', 'Therapist', 'Receptionist']),
            ],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'hire_date' => ['nullable', 'date'],
        ]);

        $employee = DB::transaction(function () use ($validated) {

            // Membuat akun login dengan username otomatis.
            $user = User::create([
                'name' => $validated['name'],
                'username' => $this->generateUsername($validated['name']),
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Menentukan role berdasarkan jabatan.
            $role = $this->getRoleByPosition($validated['position']);

            $user->assignRole($role);

            // Membuat data karyawan dengan kode sementara.
            $employee = $user->employee()->create([
                'employee_code' => 'TMP',
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'position' => $validated['position'],
                'basic_salary' => $validated['basic_salary'],
                'commission_type' => 'percentage',
                'commission_value' => 0,
                'hire_date' => $validated['hire_date'] ?? null,
                'status' => 'active',
            ]);

            // Membuat kode karyawan berdasarkan ID.
            $employee->update([
                'employee_code' => 'GW-' . str_pad(
                    $employee->id,
                    5,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);
            return $employee->load('user');
            });

            AuditLogService::record(
                'create',
                'employees',
                'Menambahkan karyawan baru: ' . $employee->user->name,
                $employee,
                null,
                [
                    'employee_code' => $employee->employee_code,
                    'name' => $employee->user->name,
                    'username' => $employee->user->username,
                    'email' => $employee->user->email,
                    'phone' => $employee->phone,
                    'position' => $employee->position,  
                    'basic_salary' => $employee->basic_salary,
                    'hire_date' => $employee->hire_date,
                    'status' => $employee->status,
                ]
            );
        return redirect()
            ->route('employees.index')
            ->with('success', 'Karyawan dan akun login berhasil dibuat.');
    }

    /**
     * Menampilkan detail karyawan.
     */
    public function show(Employee $employee)
    {
        $employee->load('user');

        return view('employees.show', compact('employee'));
    }

    /**
     * Menampilkan form edit karyawan.
     */
    public function edit(Employee $employee)
    {
        $employee->load('user');

        return view('employees.edit', compact('employee'));
    }

    /**
     * Memperbarui data karyawan dan akun login.
     * Kode karyawan tidak dapat diubah.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->ignore($employee->user_id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'position' => [
                'required',
                Rule::in([
                    'Kasir',
                    'Stylist',
                    'Therapist',
                    'Receptionist',
                ]),
            ],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'hire_date' => ['nullable', 'date'],
        ]);

        $oldValues = [
            'employee_code' => $employee->employee_code,
            'name' => $employee->user?->name,
            'username' => $employee->user?->username,
            'email' => $employee->user?->email,
            'phone' => $employee->phone,
            'address' => $employee->address,
            'position' => $employee->position,
            'basic_salary' => $employee->basic_salary,
            'hire_date' => $employee->hire_date,
        ];
        DB::transaction(function () use ($validated, $employee) {

            $user = $employee->user;

            // Update akun login.
            $user->name = $validated['name'];
            $user->email = $validated['email'];

            // Password hanya diubah jika diisi.
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }

            $user->save();

            // Sinkronisasi role berdasarkan jabatan.
            $role = $this->getRoleByPosition(
                $validated['position']
            );

            $user->syncRoles([$role]);

            // Update data karyawan tanpa mengubah kode.
            $employee->update([
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'position' => $validated['position'],
                'basic_salary' => $validated['basic_salary'],
                'commission_type' => 'percentage',
                'commission_value' => 0,
                'hire_date' => $validated['hire_date'] ?? null,
            ]);
        });
        $newValues = [
            'employee_code' => $employee->employee_code,
            'name' => $employee->user->name,
            'username' => $employee->user->username,
            'email' => $employee->user->email,
            'phone' => $employee->phone,
            'address' => $employee->address,
            'position' => $employee->position,
            'basic_salary' => $employee->basic_salary,
            'hire_date' => $employee->hire_date,
        ];

        AuditLogService::record(
            'update',
            'employees',
            'Memperbarui data karyawan: ' . $employee->user->name,
            $employee,
            $oldValues,
            $newValues
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan karyawan.
     */
    public function toggleStatus(Employee $employee)
    {
        $oldStatus = $employee->status;

        $newStatus = $oldStatus === 'active'
            ? 'inactive'
            : 'active';

        $employee->update([
            'status' => $newStatus,
        ]);

        AuditLogService::record(
            'status_change',
            'employees',
            'Mengubah status karyawan ' . $employee->user->name
                . ' dari ' . $oldStatus . ' menjadi ' . $newStatus,
            $employee,
            [
                'status' => $oldStatus,
            ],
            [
                'status' => $newStatus,
            ]
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Status karyawan berhasil diperbarui.');
    }

    /**
     * Menghapus karyawan beserta akun login secara permanen.
     */
    public function destroy(Employee $employee)
    {
        $oldValues = [
            'employee_code' => $employee->employee_code,
            'name' => $employee->user?->name,
            'username' => $employee->user?->username,
            'email' => $employee->user?->email,
            'phone' => $employee->phone,
            'position' => $employee->position,
            'basic_salary' => $employee->basic_salary,
            'hire_date' => $employee->hire_date,
            'status' => $employee->status,
        ];
        DB::transaction(function () use ($employee) {

            $user = $employee->user;

            // Hapus data karyawan terlebih dahulu
            // karena relasi user menggunakan restrictOnDelete.
            $employee->delete();

            // Hapus akun login beserta relasi role Spatie.
            $user->delete();
        });
        AuditLogService::record(
            'delete',
            'employees',
            'Menghapus karyawan: ' . ($oldValues['name'] ?? 'Tidak diketahui'),
            null,
            $oldValues,
            null
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data karyawan dan akun login berhasil dihapus.');
    }

    /**
     * Pemetaan jabatan ke role Spatie.
     */
    private function getRoleByPosition(string $position): string
    {
        return match ($position) {
            'Kasir' => 'kasir',
            'Stylist', 'Therapist', 'Receptionist' => 'karyawan',
            default => throw new \InvalidArgumentException(
                'Jabatan tidak memiliki role yang sesuai.'
            ),
        };
    }
    public function resetPassword(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = $employee->user;

        if (!$user) {
            return back()->with('error', 'Akun login karyawan tidak ditemukan.');
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);
        AuditLogService::record(
            'password_reset',
            'employees',
            'Owner melakukan reset password karyawan: ' . $user->name,
            $employee
        );

        return back()->with('success', 'Password karyawan berhasil direset.');
    }

    /**
     * Membuat username otomatis berdasarkan nama.
     */
    private function generateUsername(string $name): string
    {
        $base = Str::slug($name, '.');

        if (empty($base)) {
            $base = 'user';
        }

        $username = $base;
        $counter = 2;

        while (User::where('username', $username)->exists()) {
            $username = $base . $counter;
            $counter++;
        }

        return $username;
    }
}
