<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('whatsapp_number', 20)->default('')->after('email');
            $table->enum('role', ['customer', 'partner', 'super_admin'])->default('customer')->after('whatsapp_number');
            $table->enum('status', ['active', 'suspended'])->default('active')->after('role');

            $table->index(['role', 'status'], 'users_role_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_status_index');
            $table->dropColumn(['whatsapp_number', 'role', 'status']);
        });
    }
};
