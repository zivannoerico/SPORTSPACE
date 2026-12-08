<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['venue_id', 'is_visible', 'created_at'], 'reviews_venue_visible_created_index');
            $table->index('customer_id', 'reviews_customer_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
