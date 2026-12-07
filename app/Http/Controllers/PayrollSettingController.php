<?php

namespace App\Http\Controllers;

use App\Models\PayrollSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollSettingController extends Controller
{
    /**
     * Menampilkan pengaturan payroll.
     */
    public function index()
    {
        $setting = PayrollSetting::where('is_active', true)
            ->latest('id')
            ->first();

        if (!$setting) {
            $setting = PayrollSetting::create([
                'absence_deduction' => 0,
                'permission_deduction' => 0,
                'is_active' => true,
                'updated_by' => Auth::id(),
            ]);
        }

        return view('payroll.settings.index', compact('setting'));
    }

    /**
     * Menyimpan perubahan pengaturan payroll.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'absence_deduction' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'permission_deduction' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
        ], [
            'absence_deduction.required' => 'Nominal potongan Alpa wajib diisi.',
            'absence_deduction.numeric' => 'Nominal potongan Alpa harus berupa angka.',
            'absence_deduction.min' => 'Potongan Alpa tidak boleh negatif.',
            'permission_deduction.required' => 'Nominal potongan Izin wajib diisi.',
            'permission_deduction.numeric' => 'Nominal potongan Izin harus berupa angka.',
            'permission_deduction.min' => 'Potongan Izin tidak boleh negatif.',
        ]);

        $setting = PayrollSetting::where('is_active', true)
            ->latest('id')
            ->first();

        if (!$setting) {
            $setting = new PayrollSetting();
            $setting->is_active = true;
        }

        $setting->absence_deduction = $validated['absence_deduction'];
        $setting->permission_deduction = $validated['permission_deduction'];
        $setting->updated_by = Auth::id();
        $setting->save();

        return redirect()
            ->route('payroll.settings.index')
            ->with('success', 'Pengaturan Payroll berhasil diperbarui.');
    }
}