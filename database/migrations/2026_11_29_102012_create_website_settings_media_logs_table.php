<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value')->nullable();
            $table->string('type', 30)->default('text')->comment('text, textarea, image, json');
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul', 150)->nullable();
            $table->string('file_path');
            $table->string('tipe_file', 50)->nullable();
            $table->integer('ukuran_kb')->default(0);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 50); // CREATE, UPDATE, DELETE, LOGIN
            $table->string('modul', 80); // Gereja, Jemaat, Kegiatan, Pengurus, Settings
            $table->text('keterangan');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['modul', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('media');
        Schema::dropIfExists('website_settings');
    }
};