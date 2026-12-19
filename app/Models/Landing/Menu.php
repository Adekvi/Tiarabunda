<?php

namespace App\Models\Landing;

use App\Models\Concerns\HasMenuAccess;
use App\Models\Concerns\HasTandha;
use App\Models\Concerns\HasUripState;
use App\Models\Concerns\HasUrutan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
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
            'is_pemisah'    => 'boolean',
        ];
    }

    public function scopeAdminPanel(Builder $q): Builder
    {
        return $q->where('urip', true)
            ->where('tampil_admin', true)
            ->ordered();
    }

    public function scopeAccessibleBy(Builder $q, User $user, string $ability = 'can_view'): Builder
    {
        if (! $user->canAccessPanel()) {
            return $q->whereRaw('1 = 0');
        }

        if ($user->isSuperAdmin()) {
            return $q;
        }

        $ids = $user->accessibleMenuIds($ability);

        return $ids === []
            ? $q->whereRaw('1 = 0')
            : $q->whereIn('id', $ids);
    }

    public function scopeAccessibleWithSubmenus(Builder $q, User $user, string $ability = 'can_view'): Builder
    {
        if (! $user->canAccessPanel()) {
            return $q->whereRaw('1 = 0');
        }

        if ($user->isSuperAdmin()) {
            return $q->adminPanel()->with('adminSubmenus');
        }

        $menuIds    = $user->accessibleMenuIds($ability);
        $submenuIds = $user->accessibleSubmenuIds($ability);

        if ($menuIds === []) {
            return $q->whereRaw('1 = 0');
        }

        return $q->adminPanel()
            ->whereIn('id', $menuIds)
            ->with([
                'adminSubmenus' => static fn($sq) => $submenuIds === []
                    ? $sq->whereRaw('1 = 0')
                    : $sq->whereIn('id', $submenuIds),
            ]);
    }

    public function submenus(): HasMany
    {
        return $this->hasMany(Submenu::class)->ordered();
    }

    public function activeSubmenus(): HasMany
    {
        return $this->hasMany(Submenu::class)
            ->where('urip', true)
            ->where('tampil_ngarep', true)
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
