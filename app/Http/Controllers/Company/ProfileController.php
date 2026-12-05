<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Support\StoredFileCleanup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Perusahaan melengkapi dan memperbarui profilnya. */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $company = $request->user()->companyProfile;
        abort_unless($company, 403, 'Profil perusahaan tidak ditemukan.');

        return view('company.profile.edit', compact('company'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $company = $user->companyProfile;
        abort_unless($company, 403, 'Profil perusahaan tidak ditemukan.');

        $passwordRules = ['nullable', Password::min(8)];
        if ($request->filled('password_confirmation')) {
            $passwordRules[] = 'confirmed';
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'password' => $passwordRules,
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_profile_photo' => ['nullable', 'boolean'],
        ], [
            'profile_photo.image' => 'Foto profil harus berupa berkas gambar.',
            'profile_photo.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WebP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $oldPhotoPath = $user->profile_photo_path;
        $newPhotoPath = $request->file('profile_photo')?->store('profile-photos', 'public');
        $removePhoto = $request->boolean('remove_profile_photo');

        $user->name = $data['name'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        if ($newPhotoPath) {
            $user->profile_photo_path = $newPhotoPath;
        } elseif ($removePhoto) {
            $user->profile_photo_path = null;
        }
        $user->save();

        $oldLogoPath = $company->logo_path;
        $newLogoPath = $request->file('logo')?->store('company-logos', 'public');

        $company->update([
            'company_name' => $data['company_name'],
            'description' => $data['description'] ?? null,
            'address' => $data['address'],
            'contact' => $data['contact'],
            'logo_path' => $newLogoPath ?? $oldLogoPath,
        ]);

        if ($newLogoPath && $oldLogoPath) {
            StoredFileCleanup::deleteLogoIfUnreferenced($oldLogoPath);
        }

        if ($oldPhotoPath && ($newPhotoPath || $removePhoto)) {
            StoredFileCleanup::deleteAvatarIfUnreferenced($oldPhotoPath);
        }

        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
