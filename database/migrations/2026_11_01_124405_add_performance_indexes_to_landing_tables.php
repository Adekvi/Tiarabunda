<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $simple = [
            'menus',
            'submenus',
            'faqs',
            'beritas',
            'kegiatans',
            'fasilitas',
            'dokumens',
            'pimpinans',
            'sejarahs',
            'visimisis',
            'strukturs',
            'fakultas',
            'prodis',
            'pmbs',
            'beasiswas',
            'perpuses',
            'kariers',
            'kemahasiswaans',
        ];

        foreach ($simple as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $indexName = $table . '_urip_urutan_idx';

            if (
                Schema::hasColumn($table, 'urip')
                && Schema::hasColumn($table, 'urutan')
                && ! $this->indexExists($table, $indexName)
            ) {
                Schema::table($table, function (Blueprint $t) use ($indexName) {
                    $t->index(['urip', 'urutan'], $indexName);
                });
            }
        }

        if (
            Schema::hasTable('submenus')
            && ! $this->indexExists('submenus', 'submenus_menu_urip_urutan_idx')
        ) {
            Schema::table('submenus', function (Blueprint $t) {
                $t->index(['menu_id', 'urip', 'urutan'], 'submenus_menu_urip_urutan_idx');
            });
        }

        if (
            Schema::hasTable('prodis')
            && ! $this->indexExists('prodis', 'prodis_fak_urip_urutan_idx')
        ) {
            Schema::table('prodis', function (Blueprint $t) {
                $t->index(['fakultas_id', 'urip', 'urutan'], 'prodis_fak_urip_urutan_idx');
            });
        }

        if (
            Schema::hasTable('beritas')
            && Schema::hasColumn('beritas', 'wektu_terbit')
            && ! $this->indexExists('beritas', 'beritas_urip_terbit_idx')
        ) {
            Schema::table('beritas', function (Blueprint $t) {
                $t->index(['urip', 'wektu_terbit'], 'beritas_urip_terbit_idx');
            });
        }
    }

    public function down(): void
    {
        $simple = [
            'menus',
            'submenus',
            'faqs',
            'beritas',
            'kegiatans',
            'fasilitas',
            'dokumens',
            'pimpinans',
            'sejarahs',
            'visimisis',
            'strukturs',
            'fakultas',
            'prodis',
            'pmbs',
            'beasiswas',
            'perpuses',
            'kariers',
            'kemahasiswaans',
        ];

        foreach ($simple as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $indexName = $table . '_urip_urutan_idx';

            if ($this->indexExists($table, $indexName)) {
                Schema::table($table, function (Blueprint $t) use ($indexName) {
                    $t->dropIndex($indexName);
                });
            }
        }

        foreach (
            [
                'submenus' => 'submenus_menu_urip_urutan_idx',
                'prodis'   => 'prodis_fak_urip_urutan_idx',
                'beritas'  => 'beritas_urip_terbit_idx',
            ] as $table => $indexName
        ) {
            if (Schema::hasTable($table) && $this->indexExists($table, $indexName)) {
                Schema::table($table, function (Blueprint $t) use ($indexName) {
                    $t->dropIndex($indexName);
                });
            }
        }
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $database = Schema::getConnection()->getDatabaseName();

        $result = DB::selectOne(
            'SELECT COUNT(*) AS cnt
             FROM information_schema.statistics
             WHERE table_schema = ?
               AND table_name = ?
               AND index_name = ?',
            [$database, $table, $indexName]
        );

        return (int) ($result->cnt ?? 0) > 0;
    }
};
