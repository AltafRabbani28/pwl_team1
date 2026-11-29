<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use App\Support\StoredFileCleanup;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_STUDENT = 'student';
    public const ROLE_COMPANY = 'company';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected static function booted(): void
    {
        static::deleting(function (self $user): void {
            $resumes = [];
            $portfolios = [];
            $logos = [];
            $avatars = $user->profile_photo_path ? [$user->profile_photo_path] : [];

            $studentProfile = StudentProfile::where('user_id', $user->id)->first();
            if ($studentProfile) {
                $resumes = array_merge(
                    $resumes,
                    $studentProfile->applications()
                        ->whereNotNull('resume_file')
                        ->pluck('resume_file')
                        ->all()
                );
                $portfolios = array_merge(
                    $portfolios,
                    $studentProfile->applications()
                        ->whereNotNull('portfolio_file')
                        ->pluck('portfolio_file')
                        ->all()
                );
            }

            $companyProfile = CompanyProfile::where('user_id', $user->id)->first();
            if ($companyProfile) {
                if ($companyProfile->logo_path) {
                    $logos[] = $companyProfile->logo_path;
                }
                $resumes = array_merge(
                    $resumes,
                    $companyProfile->applications()
                        ->whereNotNull('applications.resume_file')
                        ->pluck('applications.resume_file')
                        ->all()
                );
                $portfolios = array_merge(
                    $portfolios,
                    $companyProfile->applications()
                        ->whereNotNull('applications.portfolio_file')
                        ->pluck('applications.portfolio_file')
                        ->all()
                );
            }

            StoredFileCleanup::stage($user, resumes: $resumes, logos: $logos, avatars: $avatars, portfolios: $portfolios);
        });

        static::deleted(function (self $user): void {
            StoredFileCleanup::flush($user);
        });
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'approval_status',
        'profile_photo_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ---------- Relasi ----------

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function companyProfile(): HasOne
    {
        return $this->hasOne(CompanyProfile::class);
    }

    // ---------- Helper ----------

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isCompany(): bool
    {
        return $this->role === self::ROLE_COMPANY;
    }

    public function isApproved(): bool
    {
        return $this->approval_status === self::STATUS_APPROVED;
    }

    public function profilePhotoUrl(): ?string
    {
        return $this->profile_photo_path ? asset('storage/'.$this->profile_photo_path) : null;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}