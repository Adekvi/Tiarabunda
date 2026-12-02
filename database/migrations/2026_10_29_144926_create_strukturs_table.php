<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('strukturs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('strukturs')->nullOnDelete();
            $table->string('judhul')->nullable();
            $table->string('jeneng')->nullable();
            $table->string('kunci_induk')->nullable();
            $table->string('path_foto')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('urip')->default(true);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['urip', 'urutan', 'id'], 'strukturs_urip_urutan_idx');
            $table->index(['parent_id', 'urutan'], 'strukturs_parent_urutan_idx');
            $table->index('kunci_induk', 'strukturs_kunci_induk_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('strukturs', function (Blueprint $table) {
            $table->dropIndex('strukturs_urip_urutan_idx');
            $table->dropIndex('strukturs_parent_urutan_idx');
            $table->dropIndex('strukturs_kunci_induk_idx');
        });
    }
};
