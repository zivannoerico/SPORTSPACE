<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $statuses = [
            'pending_payment',
            'pending_verification',
            'confirmed',
            'rejected',
            'expired',
            'cancelled',
            'completed',
        ];

        Schema::create('booking_status_histories', function (Blueprint $table) use ($statuses) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->enum('previous_status', $statuses)->nullable();
            $table->enum('new_status', $statuses);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->timestamp('created_at');

            $table->index(['booking_id', 'created_at'], 'booking_histories_booking_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_status_histories');
    }
};
