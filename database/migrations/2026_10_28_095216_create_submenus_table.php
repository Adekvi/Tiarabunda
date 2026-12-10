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
        Schema::create('submenus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->string('judhul');
            $table->string('tandha');
            $table->string('sub_judhul')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('urip')->default(true);
            $table->boolean('tampil_ngarep')->default(true);
            $table->boolean('tampil_admin')->default(false);
            $table->string('ikon')->nullable();
            $table->string('rute')->nullable();

            $table->json('blok_isi')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['menu_id', 'tandha']);
            $table->index(['menu_id', 'tampil_admin', 'urip'], 'submenus_admin_idx');
            $table->index(['menu_id', 'tampil_ngarep', 'urip'], 'submenus_ngarep_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submenus');
    }
};
