<?php

namespace App\Http\Controllers;

use App\Models\SalonSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SalonSettingController extends Controller
{
    public function index()
    {
        $settings = SalonSetting::firstOrCreate(
            ['id' => 1],
            ['salon_name' => 'Gween Salon']
        );

        return view('settings.salon', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'salon_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'receipt_footer' => ['nullable', 'string', 'max:2000'],
        ]);

        $settings = SalonSetting::firstOrCreate(
            ['id' => 1],
            ['salon_name' => 'Gween Salon']
        );

        $data = $request->only([
            'salon_name',
            'tagline',
            'address',
            'phone',
            'email',
            'receipt_footer',
        ]);

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $data['logo'] = $request->file('logo')
                ->store('salon', 'public');
        }

        $settings->update($data);

        return redirect()
            ->route('settings.index')
            ->with('success', 'Pengaturan salon berhasil disimpan.');
    }
}
