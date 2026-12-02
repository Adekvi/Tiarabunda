<?php

namespace App\Services\Landing\Profil;

use App\Models\Profil\Struktur;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class StrukturService
{
    public const CACHE_KEY = 'landing:profil:struktur';
    private const TTL = 600;

    /**
     * Ambil tree struktur organisasi aktif untuk halaman /profil/struktur.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTree(): array
    {
        $cached = Cache::remember(self::CACHE_KEY, self::TTL, function (): array {
            if (! class_exists(Struktur::class) || ! Schema::hasTable('strukturs')) {
                return [];
            }

            $rows = Struktur::query()
                ->select([
                    'id',
                    'parent_id',
                    'judhul',
                    'jeneng',
                    'kunci_induk',
                    'path_foto',
                    'urutan',
                ])
                ->where('urip', true)
                ->orderBy('urutan', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            if ($rows->isEmpty()) {
                return [];
            }

            $nodes = [];
            foreach ($rows as $row) {
                /** @var Struktur $row */
                $nodes[(int) $row->id] = [
                    'id'          => (int) $row->id,
                    'parent_id'   => $row->parent_id !== null ? (int) $row->parent_id : null,
                    'judhul'      => $row->judhul ?? '',
                    'jeneng'      => $row->jeneng ?? '',
                    'kunci_induk' => $row->kunci_induk,
                    'foto_url'    => $row->foto_url,
                    'urutan'      => (int) $row->urutan,
                    'children'    => [],
                ];
            }

            $roots = [];
            foreach ($nodes as &$node) {
                $parentId = $node['parent_id'];

                if ($parentId !== null && isset($nodes[$parentId])) {
                    $nodes[$parentId]['children'][] = &$node;
                } else {
                    $roots[] = &$node;
                }
            }
            unset($node);

            return $roots;
        });

        if (! is_array($cached)) {
            Cache::forget(self::CACHE_KEY);
            return [];
        }

        return $cached;
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
