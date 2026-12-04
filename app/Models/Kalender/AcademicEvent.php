<?php

namespace App\Models\Kalender;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $category
 * @property string $academic_year
 * @property string $semester
 * @property Carbon $start_date
 * @property Carbon $end_date
 * @property string|null $location
 * @property string|null $description
 * @property bool $is_holiday
 * @property bool $is_public
 * @property int|null $created_by
 * @property-read string $category_label
 * @property-read string $category_tone
 */

class AcademicEvent extends Model
{
    public const CATEGORIES = [
        'perkuliahan' => [
            'label' => 'Perkuliahan',
            'tone' => 'pri',
        ],
        'ujian' => [
            'label' => 'Ujian (UTS / UAS)',
            'tone' => 'warn',
        ],
        'pmb' => [
            'label' => 'Penerimaan Mahasiswa Baru',
            'tone' => 'info',
        ],
        'wisuda' => [
            'label' => 'Yudisium & Wisuda',
            'tone' => 'ok',
        ],
        'libur' => [
            'label' => 'Libur Nasional & Cuti',
            'tone' => 'err',
        ],
        'kegiatan' => [
            'label' => 'Kegiatan & Rapat Kampus',
            'tone' => 'neutral',
        ],
    ];

    protected $fillable = [
        'title',
        'category',
        'academic_year',
        'semester',
        'start_date',
        'end_date',
        'location',
        'description',
        'is_holiday',
        'is_public',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_holiday' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeOverlappingRange(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query
            ->whereDate('start_date', '<=', $to->toDateString())
            ->whereDate('end_date', '>=', $from->toDateString());
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category]['label'] ?? ucfirst($this->category);
    }

    public function getCategoryToneAttribute(): string
    {
        return self::CATEGORIES[$this->category]['tone'] ?? 'pri';
    }
}
