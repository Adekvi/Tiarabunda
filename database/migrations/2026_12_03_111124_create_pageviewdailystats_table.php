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
        Schema::create('pageviewdailystats', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('menu_tandha', 50)->nullable();
            $table->string('submenu_tandha', 50)->nullable();
            $table->string('device_type', 20)->nullable();
            $table->string('referrer_source', 30)->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('unique_visitors')->default(0);
            $table->unsignedBigInteger('total_duration_seconds')->default(0);
            $table->unsignedInteger('bounce_count')->default(0);
            $table->timestamps();

            $table->unique([
                'tanggal',
                'menu_tandha',
                'submenu_tandha',
                'device_type',
                'referrer_source'
            ], 'daily_stats_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pageviewdailystats');
    }
};
