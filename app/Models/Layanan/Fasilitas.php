<?php

namespace App\Models\Layanan;

use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use App\Models\Pendidikan\Program\Prodi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Fasilitas extends Model
{
    use HasUripState, HasUrutan, SoftDeletes;

    public const KATEGORI_KAMPUS = 'kampus';
    public const KATEGORI_PRODI  = 'prodi';
    public const KATEGORI_PUBLIK = 'publik';

    public const KATEGORI = [
        self::KATEGORI_KAMPUS => 'Fasilitas Kampus',
        self::KATEGORI_PRODI  => 'Fasilitas Prodi',
        self::KATEGORI_PUBLIK => 'Fasilitas Publik',
    ];

    protected $fillable = [
        'jeneng',
        'tandha',
        'kategori',
        'prodi_id',
        'katrangan',
        'path_gambar',
        'path_thumb',
        'urutan',
        'urip',
    ];

    protected function casts(): array
    {
        return [
            'prodi_id' => 'integer',
            'urip'     => 'boolean',
            'urutan'   => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            if (blank($model->tandha)) {
                $model->tandha = self::uniqueSlug($model->jeneng, $model->id);
            }

            if (blank($model->kategori) || ! array_key_exists($model->kategori, self::KATEGORI)) {
                $model->kategori = self::KATEGORI_KAMPUS;
            }

            if ($model->kategori !== self::KATEGORI_PRODI) {
                $model->prodi_id = null;
            }
        });
    }

    public static function uniqueSlug(?string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name ?: 'fasilitas');
        $slug = $base;
        $i    = 1;

        while (self::withTrashed()
            ->where('tandha', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }


    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }


    public function scopeKategori(Builder $q, string $kategori): Builder
    {
        return $q->where('kategori', $kategori);
    }

    public function scopeFiltered(Builder $q, array $f): Builder
    {
        return $q
            ->when(($f['status'] ?? null) === 'active',   fn($b) => $b->active())
            ->when(($f['status'] ?? null) === 'inactive', fn($b) => $b->inactive())
            ->when(
                filled($f['kategori'] ?? null) && array_key_exists($f['kategori'], self::KATEGORI),
                fn($b) => $b->where('kategori', $f['kategori'])
            )
            ->when(
                filled($f['prodi_id'] ?? null),
                fn($b) => $b->where('prodi_id', (int) $f['prodi_id'])
            )
            ->when(! empty($f['q']), function ($b) use ($f) {
                $t = '%' . str_replace(['%', '_'], ['\%', '\_'], trim($f['q'])) . '%';
                $b->where('jeneng', 'like', $t);
            });
    }


    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? 'Fasilitas Kampus';
    }

    public function getDeskripsiSingkatAttribute(): string
    {
        $plain = html_entity_decode(strip_tags((string) $this->katrangan), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $clean = trim(preg_replace('/\s+/', ' ', $plain) ?? '');

        return Str::limit($clean, 140);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->path_gambar ? asset('storage/' . $this->path_gambar) : null;
    }

    public function getThumbUrlAttribute(): ?string
    {
        return $this->path_thumb
            ? asset('storage/' . $this->path_thumb)
            : $this->gambar_url;
    }
}
