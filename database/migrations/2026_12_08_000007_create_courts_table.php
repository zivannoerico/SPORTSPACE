<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            $table->foreignId('sport_category_id')->constrained('sport_categories')->restrictOnDelete();
            $table->string('name', 120);
            $table->string('surface_type', 80);
            $table->string('dimensions', 60)->nullable();
            $table->decimal('hourly_price', 12, 2);
            $table->enum('status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->timestamps();

            $table->index(['venue_id', 'status'], 'courts_venue_status_index');
            $table->index('sport_category_id', 'courts_sport_category_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courts');
    }
};
