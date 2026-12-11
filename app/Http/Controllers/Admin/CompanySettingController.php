<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CompanySettingController extends Controller
{
    public function edit()
    {
        $setting = CompanySetting::firstOrFail();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = CompanySetting::firstOrFail();

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'logo_footer' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'favicon' => 'nullable|mimes:jpg,jpeg,png,webp,ico,svg|max:1024',
            'about_short' => 'nullable|string',
            'about_full' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'maps_embed' => 'nullable|string',
            'social_links' => 'nullable|array',
            'stats' => 'nullable|array',
        ]);

        foreach (['logo', 'logo_footer', 'favicon'] as $field) {
            if ($request->hasFile($field)) {
                ImageService::delete($setting->$field);
                $validated[$field] = ImageService::uploadAndConvert($request->file($field), 'settings', 800);
            }
        }

        $setting->update($validated);
        Cache::forget('company_settings'); // Auto-flush cache sesuai PRD 6.2

        return back()->with('success', 'Pengaturan perusahaan berhasil diperbarui.');
    }
}