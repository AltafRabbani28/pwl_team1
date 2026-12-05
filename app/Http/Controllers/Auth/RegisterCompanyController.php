<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\User;
use App\Support\StoredFileCleanup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Registrasi khusus perusahaan. Akun siswa dibuat oleh admin, bukan lewat form ini. */
class RegisterCompanyController extends Controller
{
    public function create(): View
    {
        return view('auth.register-company');
    }

    public function store(Request $request): RedirectResponse
    {
        // Izinkan perusahaan yang sebelumnya ditolak (dan belum pernah memiliki lowongan)
        // untuk mendaftar ulang memakai email yang sama agar kembali ke status menunggu persetujuan.
        $normalizedEmail = mb_strtolower(trim((string) $request->input('email', '')));
        $reRegisterUser = $normalizedEmail !== ''
            ? User::query()
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->where('role', User::ROLE_COMPANY)
                ->where('approval_status', User::STATUS_REJECTED)
                ->with('companyProfile')
                ->first()
            : null;

        if ($reRegisterUser && $reRegisterUser->companyProfile?->internshipPosts()->exists()) {
            $reRegisterUser = null;
        }

        $emailUniqueRule = Rule::unique('users', 'email');
        if ($reRegisterUser) {
            $emailUniqueRule = $emailUniqueRule->ignore($reRegisterUser->id);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailUniqueRule],
            'password' => ['required', 'confirmed', Password::min(8)],
            'company_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldLogoPath = null;

        DB::transaction(function () use ($data, $request, $reRegisterUser, &$oldLogoPath) {
            $logoPath = $request->file('logo')?->store('company-logos', 'public');

            if ($reRegisterUser) {
                $oldLogoPath = $reRegisterUser->companyProfile?->logo_path;

                $reRegisterUser->name = $data['name'];
                $reRegisterUser->email = $data['email'];
                $reRegisterUser->password = $data['password'];
                $reRegisterUser->approval_status = User::STATUS_PENDING;
                $reRegisterUser->created_at = now();
                $reRegisterUser->save();

                CompanyProfile::updateOrCreate(
                    ['user_id' => $reRegisterUser->id],
                    [
                        'company_name' => $data['company_name'],
                        'description' => $data['description'] ?? null,
                        'address' => $data['address'],
                        'contact' => $data['contact'],
                        'logo_path' => $logoPath,
                        'rejection_reason' => null,
                    ]
                );

                return;
            }

            // role dan approval_status diisi eksplisit di sini, bukan dari input form.
            $user = new User([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'], // di-hash otomatis oleh cast 'hashed' di User
            ]);
            $user->role = User::ROLE_COMPANY;
            $user->approval_status = User::STATUS_PENDING;
            $user->save();

            CompanyProfile::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'description' => $data['description'] ?? null,
                'address' => $data['address'],
                'contact' => $data['contact'],
                'logo_path' => $logoPath,
            ]);
        });

        if ($oldLogoPath) {
            StoredFileCleanup::deleteLogoIfUnreferenced($oldLogoPath);
        }

        return redirect()->route('login')
            ->with('status', 'Pendaftaran berhasil. Akun Anda menunggu persetujuan admin sekolah.');
    }
}
