<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('payment_account_id')->nullable()->constrained('venue_payment_accounts')->nullOnDelete();

            // Immutable payment instruction snapshot
            $table->string('bank_name_snapshot', 60);
            $table->string('account_number_snapshot', 40);
            $table->string('account_holder_snapshot', 120);
            $table->decimal('amount', 12, 2);

            $table->string('proof_disk', 20)->default('local');
            $table->string('proof_path', 255)->nullable();
            $table->enum('status', ['unpaid', 'pending_verification', 'verified', 'rejected'])->default('unpaid');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamps();

            $table->index('status', 'payments_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
