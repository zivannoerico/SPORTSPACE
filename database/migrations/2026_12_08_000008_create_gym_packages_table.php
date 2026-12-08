<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gym_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            $table->string('name', 120);
            $table->enum('access_type', ['daily_pass', 'session_pack', 'membership']);
            $table->unsignedSmallInteger('duration_days')->default(1);
            $table->unsignedSmallInteger('session_quota')->nullable();
            $table->decimal('price', 12, 2);
            $table->json('perks');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index(['venue_id', 'status'], 'gym_packages_venue_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_packages');
    }
};
