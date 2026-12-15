<?php

namespace App\Models\Pendidikan;

use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use App\Models\Pendidikan\Program\Prodi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Akreditasi extends Model
{
    use HasUripState, HasUrutan, SoftDeletes;

    protected $fillable = [
        'jeneng',
        'status_akred',
        'bagean',
        'katrangan',
        'path_gambar',
        'urutan',
        'urip',
    ];

    protected function casts(): array
    {
        return [
            'urip' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function prodi(): HasOne
    {
        return $this->hasOne(Prodi::class);
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->path_gambar) {
            return null;
        }

        if (str_starts_with($this->path_gambar, 'http')) {
            return $this->path_gambar;
        }

        $path = preg_replace('/^(storage|public)\//', '', $this->path_gambar);

        return asset('storage/' . ltrim($path, '/'));
    }
}
