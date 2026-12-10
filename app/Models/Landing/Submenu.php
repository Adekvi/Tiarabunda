<?php

namespace App\Models\Landing;

use App\Models\Concerns\HasMenuAccess;
use App\Models\Concerns\HasTandha;
use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submenu extends Model
{
    use HasUripState, HasUrutan, HasTandha, HasMenuAccess, SoftDeletes;

    protected $fillable = [
        'menu_id',
        'judhul',
        'tandha',
        'sub_judhul',
        'urutan',
        'urip',
        'tampil_ngarep',
        'tampil_admin',
        'ikon',
        'rute',
        'blok_isi',
    ];

    protected function casts(): array
    {
        return [
            'urip'          => 'boolean',
            'urutan'        => 'integer',
            'tampil_ngarep' => 'boolean',
            'tampil_admin'  => 'boolean',
            'blok_isi'      => 'array',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn() => (string) ($this->judhul ?? ''));
    }

    protected function subtitle(): Attribute
    {
        return Attribute::get(fn() => (string) ($this->sub_judhul ?? ''));
    }

    protected function blocks(): Attribute
    {
        return Attribute::get(fn() => is_array($this->blok_isi) ? $this->blok_isi : []);
    }
}
