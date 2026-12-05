<?php

namespace App\Support;

use App\Models\Application;
use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use WeakMap;

/**
 * Mengelola pembersihan berkas CV & portofolio privat (disk 'local'), logo perusahaan, dan foto profil (disk 'public')
 * secara aman ketika data terkait dihapus (termasuk akibat cascade delete di database).
 */
class StoredFileCleanup
{
    /** @var WeakMap<Model, array{resumes: list<string>, portfolios: list<string>, logos: list<string>, avatars: list<string>}>|null */
    private static ?WeakMap $pending = null;

    private static function store(): WeakMap
    {
        if (self::$pending === null) {
            self::$pending = new WeakMap;
        }

        return self::$pending;
    }

    /**
     * Catat daftar berkas milik model sebelum baris dihapus dari database.
     *
     * @param  array<int, string|null>  $resumes
     * @param  array<int, string|null>  $portfolios
     * @param  array<int, string|null>  $logos
     * @param  array<int, string|null>  $avatars
     */
    public static function stage(Model $model, array $resumes = [], array $logos = [], array $avatars = [], array $portfolios = []): void
    {
        self::store()[$model] = [
            'resumes' => array_values(array_unique(array_filter($resumes, fn ($p) => is_string($p) && $p !== ''))),
            'portfolios' => array_values(array_unique(array_filter($portfolios, fn ($p) => is_string($p) && $p !== ''))),
            'logos' => array_values(array_unique(array_filter($logos, fn ($p) => is_string($p) && $p !== ''))),
            'avatars' => array_values(array_unique(array_filter($avatars, fn ($p) => is_string($p) && $p !== ''))),
        ];
    }

    /**
     * Hapus berkas yang telah dicatat setelah penghapusan baris di database berhasil.
     * Hanya menghapus berkas yang sudah tidak dirujuk lagi oleh data lain.
     */
    public static function flush(Model $model): void
    {
        $store = self::store();
        if (! isset($store[$model])) {
            return;
        }

        $files = $store[$model];
        unset($store[$model]);

        foreach ($files['resumes'] as $resumePath) {
            self::deleteResumeIfUnreferenced($resumePath);
        }

        foreach ($files['portfolios'] as $portfolioPath) {
            self::deletePortfolioIfUnreferenced($portfolioPath);
        }

        foreach ($files['logos'] as $logoPath) {
            self::deleteLogoIfUnreferenced($logoPath);
        }

        foreach ($files['avatars'] as $avatarPath) {
            self::deleteAvatarIfUnreferenced($avatarPath);
        }
    }

    public static function deleteResumeIfUnreferenced(string $path): void
    {
        if (! self::isSafePath($path, 'resumes/')) {
            return;
        }

        if (Application::where('resume_file', $path)->exists()) {
            return;
        }

        $disk = Storage::disk('local');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public static function deletePortfolioIfUnreferenced(string $path): void
    {
        if (! self::isSafePath($path, 'portfolios/')) {
            return;
        }

        if (Application::where('portfolio_file', $path)->exists()) {
            return;
        }

        $disk = Storage::disk('local');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public static function deleteLogoIfUnreferenced(string $path): void
    {
        if (! self::isSafePath($path, 'company-logos/')) {
            return;
        }

        if (CompanyProfile::where('logo_path', $path)->exists()) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public static function deleteAvatarIfUnreferenced(string $path): void
    {
        if (! self::isSafePath($path, 'profile-photos/')) {
            return;
        }

        if (User::where('profile_photo_path', $path)->exists()) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    private static function isSafePath(string $path, string $requiredPrefix): bool
    {
        return str_starts_with($path, $requiredPrefix) && ! str_contains($path, '..');
    }
}
