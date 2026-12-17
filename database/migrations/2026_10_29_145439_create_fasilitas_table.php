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
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prodi_id')
                ->nullable()
                ->constrained('prodis')
                ->nullOnDelete();
            $table->string('jeneng')->nullable();
            $table->string('tandha')->unique()->nullable();
            $table->string('kategori', 20)
                ->default('kampus')
                ->index();
            $table->text('katrangan')->nullable();
            $table->string('path_gambar')->nullable();
            $table->string('path_thumb')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('urip')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fasilitas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('prodi_id');
            $table->dropIndex(['kategori']);
            $table->dropColumn('kategori');
        });
    }
};
