<?php

namespace App\Models\Concerns;

use App\Models\Landing\MenuAccess;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @mixin Model
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, MenuAccess> $roleAccesses
 */
trait HasMenuAccess
{
    public function roleAccesses(): MorphMany
    {
        return $this->morphMany(MenuAccess::class, 'menuable');
    }

    public function scopeForAdmin(Builder $query): Builder
    {
        return $query->where('tampil_admin', true);
    }

    public function scopeForLanding(Builder $query): Builder
    {
        return $query->where('tampil_ngarep', true);
    }

    public function scopeAccessibleBy(Builder $query, string $role): Builder
    {
        return $query->whereHas('roleAccesses', fn($q) => $q->where('role', $role));
    }

    public function getAssignedRolesAttribute(): array
    {
        return $this->roleAccesses()->pluck('role')->all();
    }

    public function syncRoles(array $roles): void
    {
        $roles = array_values(array_unique(array_filter($roles)));

        $this->roleAccesses()->whereNotIn('role', $roles)->delete();

        $existing = $this->roleAccesses()->pluck('role')->all();

        foreach (array_diff($roles, $existing) as $role) {
            $this->roleAccesses()->create(['role' => $role]);
        }
    }
}
