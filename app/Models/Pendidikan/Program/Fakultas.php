<?php

namespace App\Models\Pendidikan\Program;

use App\Models\Concerns\HasTandha;
use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fakultas extends Model
{
    use HasUripState, HasUrutan, HasTandha, SoftDeletes;

    protected $fillable = [
        'jeneng',
        'tandha',
        'kodhe',
        'katrangan',
        'path_foto',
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

            if (file_exists(public_path($path))) {
                return asset($path);
            }

            return asset('storage/' . ltrim($path, '/'));
        });
    }

    public function prodis(): HasMany
    {
        return $this->hasMany(Prodi::class)->ordered();
    }

    public function activeProdis(): HasMany
    {
        return $this->hasMany(Prodi::class)
            ->where((new Prodi)->getTable() . '.urip', true)
            ->ordered();
    }
}
