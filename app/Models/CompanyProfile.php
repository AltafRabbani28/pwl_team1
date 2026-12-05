<?php

namespace App\Models;

use App\Support\StoredFileCleanup;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class CompanyProfile extends Model
{
    protected static function booted(): void
    {
        static::deleting(function (self $company): void {
            $resumes = $company->applications()
                ->whereNotNull('applications.resume_file')
                ->pluck('applications.resume_file')
                ->all();
            $portfolios = $company->applications()
                ->whereNotNull('applications.portfolio_file')
                ->pluck('applications.portfolio_file')
                ->all();

            StoredFileCleanup::stage(
                $company,
                resumes: $resumes,
                logos: [$company->logo_path],
                portfolios: $portfolios,
            );
        });

        static::deleted(function (self $company): void {
            StoredFileCleanup::flush($company);
        });
    }
    protected $fillable = [
        'user_id',
        'company_name',
        'description',
        'address',
        'contact',
        'rejection_reason',
        'logo_path',
    ];

    // ---------- Relasi ----------

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function internshipPosts(): HasMany
    {
        return $this->hasMany(InternshipPost::class, 'company_id');
    }

    /**
     * Semua lamaran yang masuk ke lowongan milik perusahaan ini.
     */
    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(
            Application::class,
            InternshipPost::class,
            'company_id', // FK di internship_posts
            'post_id',    // FK di applications
        );
    }
}
