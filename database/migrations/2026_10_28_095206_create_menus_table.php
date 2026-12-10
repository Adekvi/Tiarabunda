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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('judhul');
            $table->string('tandha')->unique();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('urip')->default(true);
            $table->boolean('tampil_ngarep')->default(true);
            $table->boolean('tampil_admin')->default(false);
            $table->string('ikon')->nullable();
            $table->string('rute')->nullable();
            $table->boolean('is_pemisah')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tampil_admin', 'urip', 'urutan'], 'menus_admin_idx');
            $table->index(['tampil_ngarep', 'urip', 'urutan'], 'menus_ngarep_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
