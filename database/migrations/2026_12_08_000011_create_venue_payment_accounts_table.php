<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venue_payment_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            $table->string('bank_name', 60);
            $table->string('account_number', 40);
            $table->string('account_holder', 120);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index(['venue_id', 'status', 'is_primary'], 'venue_payment_accounts_lookup_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venue_payment_accounts');
    }
};
