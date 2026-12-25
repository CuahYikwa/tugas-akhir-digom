<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jemaat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gereja_id')->constrained('gerejas')->cascadeOnDelete();
            $table->string('nomor_induk', 50)->unique();
            $table->string('nama_lengkap', 150);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->enum('status_keluarga', ['Kepala Keluarga', 'Istri', 'Anak', 'Lainnya'])->default('Kepala Keluarga');
            $table->string('no_telepon', 25)->nullable();
            $table->string('foto')->nullable();
            $table->boolean('tampilkan_publik')->default(true)->comment('Kontrol privasi tampilan publik');
            $table->timestamps();

            $table->index(['gereja_id', 'nama_lengkap']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jemaat');
    }
};