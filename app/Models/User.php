<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Database\Factories\UserFactory;

use App\Auth\UserRole;
use App\Models\Landing\MenuAccess;
use App\Models\Pengguna\Profile;
use App\Models\Pengguna\UserLoginLog;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// #[Fillable(['name', 'email', 'password', 'role', 'theme_mode'])]
// #[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'is_active',
        'password',
        'theme_mode',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'role'              => UserRole::class,
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SUPERADMIN;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [UserRole::SUPERADMIN, UserRole::ADMIN], true);
    }

    public function canAccessPanel(): bool
    {
        return $this->is_active && ($this->role?->canAccessPanel() ?? false);
    }

    /**
     * Cek apakah user memiliki izin pada slug menu tertentu
     */
    public function hasMenuAccess(string $menuSlug, string $ability = 'can_view'): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        return MenuAccess::query()
            ->where('role', $this->role->value)
            ->whereHas('menu', fn($q) => $q->where('slug', $menuSlug)->where('is_active', true))
            ->where($ability, true)
            ->exists();
    }

    public function loginLogs(): HasMany
    {
        return $this->hasMany(UserLoginLog::class);
    }

    public function latestLogin(): HasOne
    {
        return $this->hasOne(UserLoginLog::class)->latestOfMany('logged_in_at');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->avatar_url);
    }

    protected function avatarFullUrl(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->avatar_full_url);
    }

    protected function phone(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->phone);
    }

    protected function position(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->position);
    }

    protected function address(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->address);
    }

    protected function bio(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->bio);
    }
}
