<?php

namespace App\Models\Pendidikan\Program;

use App\Models\Concerns\HasTandha;
use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use App\Models\Pendidikan\Akreditasi;
use App\Models\Layanan\Fasilitas;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prodi extends Model
{
    use HasUripState, HasUrutan, HasTandha, SoftDeletes;

    protected $fillable = [
        'fakultas_id',
        'akreditasi_id',
        'jeneng',
        'tandha',
        'undhak',
        'katrangan',
        'path_foto',
        'urutan',
        'urip',
    ];

    protected function casts(): array
    {
        return [
            'urip'   => 'boolean',
            'urutan' => 'integer',
        ];
    }

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            $path = trim((string) $this->path_foto);
            if ($path === '') {
                return null;
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
                return $path;
            }

            if (
                str_starts_with($path, 'storage/') ||
                str_starts_with($path, 'landing/') ||
                str_starts_with($path, 'assets/') ||
                str_starts_with($path, 'seed/')
            ) {
                return asset($path);
            }

            return asset('storage/' . ltrim($path, '/'));
        });
    }

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class, 'prodi_id');
    }

    public function activeFasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class, 'prodi_id')
            ->where('urip', true)
            ->orderBy('urutan');
    }

    public function akreditasi(): BelongsTo
    {
        return $this->belongsTo(Akreditasi::class);
    }
}
