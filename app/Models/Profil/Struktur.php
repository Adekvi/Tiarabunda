<?php

namespace App\Models\Profil;

use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Struktur extends Model
{
    use HasUripState, HasUrutan, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'judhul',
        'jeneng',
        'kunci_induk',
        'path_foto',
        'urutan',
        'urip',
    ];

    protected function casts(): array
    {
        return [
            'parent_id' => 'integer',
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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Struktur::class, 'parent_id')
            ->select(['id', 'judhul', 'jeneng', 'kunci_induk', 'urip']);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Struktur::class, 'parent_id')
            ->select(['id', 'parent_id', 'judhul', 'jeneng', 'kunci_induk', 'path_foto', 'urutan', 'urip'])
            ->orderBy('urutan');
    }
    
    public static function descendantIdsOf(int $rootId): array
    {
        $rows = static::withTrashed()
            ->select(['id', 'parent_id'])
            ->get();

        $byParent = [];
        foreach ($rows as $row) {
            if ($row->parent_id !== null) {
                $byParent[$row->parent_id][] = (int) $row->id;
            }
        }

        $descendants = [];
        $stack = [$rootId];

        while ($stack !== []) {
            $current = array_pop($stack);
            foreach ($byParent[$current] ?? [] as $childId) {
                if (! in_array($childId, $descendants, true)) {
                    $descendants[] = $childId;
                    $stack[] = $childId;
                }
            }
        }

        return $descendants;
    }
}