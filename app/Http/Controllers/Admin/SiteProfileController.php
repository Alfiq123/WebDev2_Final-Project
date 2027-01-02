<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteProfileController extends Controller
{
    public function edit(): View
    {
        $siteProfile = SiteProfile::query()->first();

        return view('admin.site-profile.edit', compact('siteProfile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'about_text' => ['required', 'string', 'min:10'],
            'email' => ['nullable', 'email', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/', 'max:150'],
            'phone' => ['nullable', 'regex:/^\d{4}-\d{4}-\d{4}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'site_name.required' => 'Nama website belum diisi.',
            'about_text.required' => 'Deskripsi tentang website belum diisi.',
            'email.email' => 'Format email salah.',
            'email.regex' => 'Tulis email seperti nama@domain.com.',
            'phone.regex' => 'Nomor telepon harus 12 angka dengan format xxxx-xxxx-xxxx.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $siteProfile = SiteProfile::query()->first() ?? new SiteProfile();

        $data = [
            'site_name' => $validated['site_name'],
            'tagline' => $validated['tagline'] ?? null,
            'about_text' => $validated['about_text'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            if ($siteProfile->logo && Storage::disk('public')->exists($siteProfile->logo)) {
                Storage::disk('public')->delete($siteProfile->logo);
            }

            $data['logo'] = $request->file('logo')->store('site', 'public');
        }

        $siteProfile->fill($data)->save();

        return redirect()->route('admin.site-profile.edit')
            ->with('success', 'Profil website berhasil disimpan.');
    }
}
