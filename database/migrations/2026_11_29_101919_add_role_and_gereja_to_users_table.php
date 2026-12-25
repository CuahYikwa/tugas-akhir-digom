<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin_klasis', 'admin_gereja'])->default('admin_gereja')->after('password');
            $table->foreignId('gereja_id')->nullable()->after('role')->constrained('gerejas')->nullOnDelete();
            $table->boolean('is_active')->default(true)->after('gereja_id');

            $table->index(['role', 'gereja_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['gereja_id']);
            $table->dropColumn(['role', 'gereja_id', 'is_active']);
        });
    }
};