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
        Schema::create('pageviews', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->char('visitor_hash', 64);
            $table->string('menu', 30);
            $table->string('submenu', 120)->nullable();
            $table->string('path', 191);
            $table->string('device', 10);
            $table->string('source', 10);
            $table->string('referrer_host', 120)->nullable();
            $table->unsignedSmallInteger('duration')->nullable();
            $table->dateTime('viewed_at');
            $table->index(['viewed_at', 'visitor_hash']);
            $table->index(['path', 'viewed_at']);
            $table->index(['menu', 'viewed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pageviews');
    }
};
