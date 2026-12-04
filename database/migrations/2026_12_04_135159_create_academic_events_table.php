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
        Schema::create('academic_events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('category', 40)->default('perkuliahan');
            $table->string('academic_year', 20)->default('2026/2027');
            $table->string('semester', 20)->default('ganjil');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('location', 140)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_holiday')->default(false);
            $table->boolean('is_public')->default(true);
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['start_date', 'end_date']);
            $table->index(['academic_year', 'semester']);
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_events');
    }
};
