<?php

namespace App\Models\Pengguna;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    protected $table = 'profiles';

    protected $fillable = [
        'user_id',
        'avatar',
        'avatar_thumb',
        'phone',
        'position',
        'address',
        'bio',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        $path = $this->avatar_thumb ?: $this->avatar;

        return $this->resolvePublicUrl($path);
    }

    public function getAvatarFullUrlAttribute(): ?string
    {
        return $this->resolvePublicUrl($this->avatar);
    }

    private function resolvePublicUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return $disk->url($path);
    }
}
