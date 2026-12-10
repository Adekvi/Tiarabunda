<?php

namespace App\Models\Landing;

use App\Models\Concerns\HasMenuAccess;
use App\Models\Concerns\HasTandha;
use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasUripState, HasUrutan, HasTandha, HasMenuAccess, SoftDeletes;

    protected $fillable = [
        'judhul',
        'tandha',
        'urutan',
        'urip',
        'tampil_ngarep',
        'tampil_admin',
        'ikon',
        'rute',
        'is_pemisah',
    ];

    protected function casts(): array
    {
        return [
            'urip'          => 'boolean',
            'urutan'        => 'integer',
            'tampil_ngarep' => 'boolean',
            'tampil_admin'  => 'boolean',
        ];
    }

    public function submenus(): HasMany
    {
        return $this->hasMany(Submenu::class)->ordered();
    }

    public function activeSubmenus(): HasMany
    {
        return $this->hasMany(Submenu::class)
            ->where('urip', true)
            ->where('tampil_ngarep', true) // fix: dulu tidak difilter konteks landing-nya
            ->ordered();
    }

    public function adminSubmenus(): HasMany
    {
        return $this->hasMany(Submenu::class)
            ->where('urip', true)
            ->where('tampil_admin', true)
            ->ordered();
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn() => (string) ($this->judhul ?? ''));
    }
}
