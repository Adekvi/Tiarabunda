<?php

namespace App\Models\Layanan;

use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use App\Models\Pendidikan\Program\Prodi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Fasilitas extends Model
{
    use HasUripState, HasUrutan, SoftDeletes;

    public const KATEGORI_KAMPUS       = 'kampus';
    public const KATEGORI_LABORATORIUM = 'laboratorium';
    public const KATEGORI_PRODI        = 'prodi';
    public const KATEGORI_PUBLIK       = 'publik';

    public const KATEGORI_META = [
        self::KATEGORI_KAMPUS => [
            'label'       => 'Fasilitas Kampus',
            'short'       => 'Kampus',
            'warna'       => 'biru',
            'butuh_prodi' => false,
        ],
        self::KATEGORI_LABORATORIUM => [
            'label'       => 'Laboratorium',
            'short'       => 'Lab',
            'warna'       => 'ungu',
            'butuh_prodi' => false,
        ],
        self::KATEGORI_PRODI => [
            'label'       => 'Fasilitas Prodi',
            'short'       => 'Prodi',
            'warna'       => 'toska',
            'butuh_prodi' => true,
        ],
        self::KATEGORI_PUBLIK => [
            'label'       => 'Fasilitas Publik',
            'short'       => 'Publik',
            'warna'       => 'oranye',
            'butuh_prodi' => false,
        ],
    ];

    public const KATEGORI = [
        self::KATEGORI_KAMPUS       => 'Fasilitas Kampus',
        self::KATEGORI_LABORATORIUM => 'Laboratorium',
        self::KATEGORI_PRODI        => 'Fasilitas Prodi',
        self::KATEGORI_PUBLIK       => 'Fasilitas Publik',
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

            $kat = mb_strtolower(trim((string) $model->kategori));
            $model->kategori = array_key_exists($kat, self::KATEGORI_META)
                ? $kat
                : self::KATEGORI_KAMPUS;

            if (! self::kategoriButuhProdi($model->kategori)) {
                $model->prodi_id = null;
            }
        });

        static::saved(fn() => self::forgetCaches());
        static::deleted(fn() => self::forgetCaches());
        static::restored(fn() => self::forgetCaches());
        static::forceDeleted(fn() => self::forgetCaches());
    }

    /* ================= HELPER KATEGORI & PRODI (REUSABLE) ================= */

    public static function kategoriSlugs(): array
    {
        return array_keys(self::KATEGORI_META);
    }

    public static function kategoriOptions(): array
    {
        return self::KATEGORI_META;
    }

    public static function kategoriMeta(?string $slug): array
    {
        $key = mb_strtolower(trim((string) $slug));

        return self::KATEGORI_META[$key] ?? [
            'label'       => Str::headline($key ?: self::KATEGORI_KAMPUS),
            'short'       => Str::headline($key ?: self::KATEGORI_KAMPUS),
            'warna'       => 'abu',
            'butuh_prodi' => false,
        ];
    }

    public static function kategoriButuhProdi(?string $slug): bool
    {
        return (bool) self::kategoriMeta($slug)['butuh_prodi'];
    }

    public static function formatProdiLabel(?string $jeneng, ?string $undhak): string
    {
        $nama      = trim((string) $jeneng);
        $jenjang   = trim((string) $undhak);
        $isProfesi = str_starts_with(mb_strtolower($nama), 'pendidikan profesi')
            || mb_strtolower($jenjang) === 'bdn';

        if ($jenjang !== '' && ! $isProfesi && ! str_starts_with(mb_strtolower($nama), mb_strtolower($jenjang))) {
            return "{$jenjang} {$nama}";
        }

        return $nama;
    }

    public static function prodiOptions(): Collection
    {
        return Prodi::query()
            ->where('urip', true)
            ->orderBy('urutan')
            ->orderBy('jeneng')
            ->get(['id', 'jeneng', 'undhak', 'tandha'])
            ->map(function ($p) {
                $p->label = self::formatProdiLabel($p->jeneng, $p->undhak);
                return $p;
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

    public static function forgetCaches(): void
    {
        Cache::forget('landing.fasilitas');
        Cache::forget('landing.home.fasilitas');

        $fasilitasSvc = \App\Services\Landing\Layanan\FasilitasService::class;
        if (class_exists($fasilitasSvc) && method_exists($fasilitasSvc, 'clearCache')) {
            app($fasilitasSvc)->clearCache();
        }

        $homeSvc = \App\Services\Landing\LandingHomeService::class;
        if (class_exists($homeSvc) && method_exists($homeSvc, 'forgetFasilitas')) {
            app($homeSvc)->forgetFasilitas();
        }
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    public function scopeKategori(Builder $q, string $kategori): Builder
    {
        return $q->where('kategori', mb_strtolower(trim($kategori)));
    }

    public function scopeForLanding(Builder $q): Builder
    {
        return $q->active()
            ->select([
                'id',
                'prodi_id',
                'jeneng',
                'tandha',
                'kategori',
                'katrangan',
                'path_gambar',
                'path_thumb',
                'urutan',
                'urip',
            ])
            ->with('prodi:id,jeneng,undhak,tandha')
            ->ordered();
    }

    public function scopeFiltered(Builder $q, array $f): Builder
    {
        $kat = mb_strtolower(trim((string) ($f['kategori'] ?? '')));
        $validKat = $kat !== '' && array_key_exists($kat, self::KATEGORI_META);

        return $q
            ->when(($f['status'] ?? null) === 'active',   fn($b) => $b->active())
            ->when(($f['status'] ?? null) === 'inactive', fn($b) => $b->inactive())
            ->when($validKat, fn($b) => $b->where('kategori', $kat))
            ->when(
                filled($f['prodi_id'] ?? null) && (! $validKat || self::kategoriButuhProdi($kat)),
                fn($b) => $b->where('prodi_id', (int) $f['prodi_id'])
            )
            ->when(! empty($f['q']), function ($b) use ($f) {
                $t = '%' . str_replace(['%', '_'], ['\%', '\_'], trim($f['q'])) . '%';
                $b->where('jeneng', 'like', $t);
            });
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::kategoriMeta($this->kategori)['label'];
    }

    public function getKategoriPendekAttribute(): string
    {
        return self::kategoriMeta($this->kategori)['short'];
    }

    public function getKategoriWarnaAttribute(): string
    {
        return self::kategoriMeta($this->kategori)['warna'];
    }

    public function getKategoriButuhProdiAttribute(): bool
    {
        return (bool) self::kategoriMeta($this->kategori)['butuh_prodi'];
    }

    public function getDeskripsiSingkatAttribute(): string
    {
        $plain = html_entity_decode(strip_tags((string) $this->katrangan), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $clean = trim(preg_replace('/\s+/', ' ', $plain) ?? '');

        return Str::limit($clean, 140);
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->path_gambar ? asset('storage/' . ltrim($this->path_gambar, '/')) : null;
    }

    public function getThumbUrlAttribute(): ?string
    {
        return $this->path_thumb
            ? asset('storage/' . ltrim($this->path_thumb, '/'))
            : $this->gambar_url;
    }
}
