<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\StoredFileCleanup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Siswa memperbarui kontak, alamat, dan kata sandi. Data identitas akademik dikelola admin sekolah. */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $student = $request->user()->studentProfile;
        abort_unless($student, 403, 'Profil siswa belum tersedia. Hubungi admin sekolah.');

        $student->loadMissing('major');

        return view('student.profile.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $student = $user->studentProfile;
        abort_unless($student, 403, 'Profil siswa belum tersedia. Hubungi admin sekolah.');

        $passwordRules = ['nullable', Password::min(8)];
        if ($request->filled('password_confirmation')) {
            $passwordRules[] = 'confirmed';
        }

        // Nama, NISN, asal sekolah, dan kompetensi keahlian/jurusan terkunci (hanya admin yang boleh mengubah).
        $data = $request->validate([
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:30'],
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

        $userDirty = false;
        if (! empty($data['password'])) {
            $user->password = $data['password'];
            $userDirty = true;
        }
        if ($newPhotoPath) {
            $user->profile_photo_path = $newPhotoPath;
            $userDirty = true;
        } elseif ($removePhoto) {
            $user->profile_photo_path = null;
            $userDirty = true;
        }
        if ($userDirty) {
            $user->save();
        }

        $student->update([
            'address' => $data['address'] ?? null,
            'phone' => $data['phone'] ?? null,
        ]);

        if ($oldPhotoPath && ($newPhotoPath || $removePhoto)) {
            StoredFileCleanup::deleteAvatarIfUnreferenced($oldPhotoPath);
        }

        return back()->with('success', 'Profil siswa berhasil diperbarui.');
    }
}
