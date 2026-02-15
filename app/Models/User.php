<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\OneTimePasswords\Models\Concerns\HasOneTimePasswords;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, HasOneTimePasswords, HasRoles, InteractsWithMedia, Notifiable, TwoFactorAuthenticatable;

    protected $guard_name = 'api';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'office',
        'address',
        'password',
        'referral',
        'is_corporate',
        'status',
        'tipe_owner_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_corporate' => 'boolean',
            'status' => \App\Enums\UserStatusEnum::class,
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    #[Scope]
    public function isSuperAdmin()
    {
        return $this->hasRole('superadmin');
    }

    #[Scope]
    public function isUser()
    {
        return $this->hasRole('user');
    }

    #[Scope]
    public function isOwner()
    {
        return $this->hasRole('owner');
    }

    #[Scope]
    public function isSales()
    {
        return $this->hasRole('sales');
    }

    public function programs()
    {
        return $this->hasMany(Program\Program::class, 'owner_id');
    }

    public function programRegistrations()
    {
        return $this->hasMany(Program\ProgramRegistration::class, 'sales_id');
    }

    public function programShares()
    {
        return $this->hasMany(Program\ProgramShare::class, 'shared_by');
    }

    public function referrals()
    {
        return $this->hasMany(User\UserReferral::class, 'referrer_id');
    }

    public function referedBy()
    {
        return $this->hasOne(User\UserReferral::class, 'referrable_id');
    }

    public function likes()
    {
        return $this->hasMany(User\UserLike::class);
    }

    public function typeOwner()
    {
        return $this->belongsTo(\App\Models\TypeOwner::class, 'tipe_owner_id');
    }
}
