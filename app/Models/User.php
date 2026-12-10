<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Database\Factories\UserFactory;

use App\Models\Pengguna\Profile;
use App\Models\Pengguna\UserLoginLog;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'theme_mode'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Selalu eager-load relasi profile agar bebas N+1 query di topbar, sidebar, dan daftar user.
     *
     * @var list<string>
     */
    protected $with = ['profile'];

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
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin'], true);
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
