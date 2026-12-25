<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class WebsiteSettingController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_title'       => ['required', 'string', 'max:200'],
            'hero_title'       => ['required', 'string', 'max:200'],
            'hero_description' => ['required', 'string'],
            'hero_paragraph_2' => ['nullable', 'string'],
            'profil_gereja'    => ['required', 'string'],
            'visi'             => ['required', 'string'],
            'misi'             => ['required', 'string'],
            'kontak_whatsapp'  => ['nullable', 'string', 'max:30'],
            'kontak_email'     => ['nullable', 'email', 'max:150'],
            'kontak_alamat'    => ['nullable', 'string'],
            'sosmed_facebook'  => ['nullable', 'string', 'max:255'],
            'sosmed_instagram' => ['nullable', 'string', 'max:255'],
            'footer_text'      => ['required', 'string', 'max:255'],
            'site_logo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hero_bg_image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $textKeys = [
            'site_title', 'hero_title', 'hero_description', 'hero_paragraph_2',
            'profil_gereja', 'visi', 'misi', 'kontak_whatsapp', 'kontak_email',
            'kontak_alamat', 'sosmed_facebook', 'sosmed_instagram', 'footer_text',
        ];

        foreach ($textKeys as $key) {
            WebsiteSetting::setVal($key, $validated[$key] ?? '', 'textarea');
        }

        // Pastikan folder public/uploads/settings tersedia
        $uploadDir = public_path('uploads/settings');
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        // Upload Logo GKII
        if ($request->hasFile('site_logo')) {
            $oldLogo = WebsiteSetting::getVal('site_logo');
            if ($oldLogo && File::exists(public_path($oldLogo))) {
                File::delete(public_path($oldLogo));
            }
            $file = $request->file('site_logo');
            $filename = 'logo-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            WebsiteSetting::setVal('site_logo', 'uploads/settings/' . $filename, 'image');
        }

        // Upload Background Hero
        if ($request->hasFile('hero_bg_image')) {
            $oldBg = WebsiteSetting::getVal('hero_bg_image');
            if ($oldBg && File::exists(public_path($oldBg))) {
                File::delete(public_path($oldBg));
            }
            $file = $request->file('hero_bg_image');
            $filename = 'hero-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            WebsiteSetting::setVal('hero_bg_image', 'uploads/settings/' . $filename, 'image');
        }

        ActivityLog::record('UPDATE', 'Pengaturan Website', 'Memperbarui konten dan gambar website.');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan website, logo, dan gambar latar belakang berhasil disimpan.');
    }
}