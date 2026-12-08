<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('court_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            $table->foreignId('court_id')->nullable()->constrained('courts')->cascadeOnDelete();
            $table->date('block_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('reason', 191);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['venue_id', 'block_date'], 'court_blocks_venue_date_index');
            $table->index(['court_id', 'block_date'], 'court_blocks_court_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('court_blocks');
    }
};
