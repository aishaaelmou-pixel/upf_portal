<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_STUDENT = 'student';

    public const ROLE_PROFESSOR = 'professor';

    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'is_active',
        'email_verified_at', 'google_id', 'microsoft_id', 'two_factor_secret', 'qr_secret', 'face_id',
        'id_card_token', 'id_card_path', 'id_card_active', 'id_card_short',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'id_card_active' => 'boolean',
        ];
    }

    public function isIdCardActive(): bool
    {
        return (bool) $this->id_card_active;
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function professor(): HasOne
    {
        return $this->hasOne(Professor::class);
    }

    public function adminRequests(): HasMany
    {
        return $this->hasMany(AdminRequest::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isProfessor(): bool
    {
        return $this->role === self::ROLE_PROFESSOR;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => route('admin.dashboard'),
            self::ROLE_PROFESSOR => route('professor.dashboard'),
            default => route('student.dashboard'),
        };
    }

    public function hasTwoFactorEnabled(): bool
    {
        return !empty($this->two_factor_secret);
    }

    public function hasBiometricsEnabled(): bool
    {
        return !empty($this->face_id);
    }
}
