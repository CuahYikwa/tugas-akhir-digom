<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gereja_id')->nullable()->constrained('gerejas')->cascadeOnDelete()->comment('Null berarti kegiatan tingkat Daerah/Klasis');
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->string('kategori', 100)->default('Ibadah & Pelayanan');
            $table->date('tanggal_kegiatan');
            $table->string('waktu_kegiatan', 50)->nullable();
            $table->string('lokasi', 150);
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['gereja_id', 'tanggal_kegiatan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};