<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('venue_id')->constrained('venues')->restrictOnDelete();
            $table->enum('booking_type', ['court_hourly', 'gym_package']);
            $table->foreignId('court_id')->nullable()->constrained('courts')->restrictOnDelete();
            $table->foreignId('gym_package_id')->nullable()->constrained('gym_packages')->restrictOnDelete();

            // Schedule & Gym usage tracking
            $table->date('booking_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->unsignedTinyInteger('duration_hours')->nullable();
            $table->date('valid_until')->nullable();
            $table->unsignedSmallInteger('package_session_quota')->nullable();
            $table->unsignedSmallInteger('remaining_sessions')->nullable();
            $table->enum('package_usage_status', ['pending', 'active', 'used_up', 'expired', 'cancelled'])->nullable();

            // Price snapshots (decimal, never float)
            $table->string('item_name_snapshot', 150);
            $table->decimal('unit_price_snapshot', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('service_fee', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            $table->enum('status', [
                'pending_payment',
                'pending_verification',
                'confirmed',
                'rejected',
                'expired',
                'cancelled',
                'completed',
            ])->default('pending_payment');

            $table->timestamp('expires_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['court_id', 'booking_date', 'status'], 'bookings_court_date_status_index');
            $table->index(['customer_id', 'status'], 'bookings_customer_status_index');
            $table->index(['venue_id', 'booking_date'], 'bookings_venue_date_index');
            $table->index(['status', 'expires_at'], 'bookings_status_expires_index');
            $table->index(['booking_type', 'package_usage_status', 'valid_until'], 'bookings_gym_usage_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
