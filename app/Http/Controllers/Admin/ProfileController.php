<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\StoredFileCleanup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Admin sekolah mengelola profil akun, foto profil, dan kata sandinya. */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $passwordRules = ['nullable', Password::min(8)];
        if ($request->filled('password_confirmation')) {
            $passwordRules[] = 'confirmed';
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => $passwordRules,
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

        if ($oldPhotoPath && ($newPhotoPath || $removePhoto)) {
            StoredFileCleanup::deleteAvatarIfUnreferenced($oldPhotoPath);
        }

        return back()->with('success', 'Profil admin berhasil diperbarui.');
    }
}
