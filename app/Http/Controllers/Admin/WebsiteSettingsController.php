<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WebsiteSettingsController extends Controller
{
    /**
     * Form pengaturan website (logo, favicon, nama toko, kontak).
     */
    public function index(): View
    {
        $keys = [
            'store_name', 'store_tagline', 'logo_path', 'favicon_path',
            'contact_email', 'contact_phone', 'contact_address',
            'social_instagram', 'social_tiktok', 'social_whatsapp',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = Setting::get($key);
        }

        return view('admin.websiteSettings.index', compact('settings'));
    }

    /**
     * Simpan pengaturan website.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:100',
            'store_tagline' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'contact_address' => 'nullable|string|max:500',
            'social_instagram' => 'nullable|url|max:255',
            'social_tiktok' => 'nullable|url|max:255',
            'social_whatsapp' => 'nullable|string|max:30',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico,jpg,jpeg,webp|max:1024',
        ]);

        foreach (['store_name', 'store_tagline', 'contact_email', 'contact_phone', 'contact_address', 'social_instagram', 'social_tiktok', 'social_whatsapp'] as $key) {
            Setting::set($key, $validated[$key] ?? null);
        }

        if ($request->hasFile('logo')) {
            $old = Setting::get('logo_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            Setting::set('logo_path', $request->file('logo')->store('settings', 'public'));
        }

        if ($request->hasFile('favicon')) {
            $old = Setting::get('favicon_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            Setting::set('favicon_path', $request->file('favicon')->store('settings', 'public'));
        }

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
