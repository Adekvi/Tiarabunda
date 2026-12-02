<?php

namespace App\Models\Profil;

use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sejarah extends Model
{
    use HasUripState, HasUrutan, SoftDeletes;

    protected $fillable = [
        'dianyari_dening',
        'judhul',
        'isi',
        'kronologi',
        'path_sampul',
        'urutan',
        'urip',
    ];

    protected function casts(): array
    {
        return [
            'urip' => 'boolean',
            'urutan' => 'integer',
            'kronologi' => 'array',
        ];
    }

    protected function sampulUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $path = trim((string) $this->path_sampul);
            if ($path === '') {
                return null;
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
                return $path;
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }

            return asset('storage/' . ltrim($path, '/'));
        });
    }

    public function penganyar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dianyari_dening');
    }
}
