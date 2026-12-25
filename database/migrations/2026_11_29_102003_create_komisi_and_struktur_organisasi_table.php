<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komisi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_komisi', 150);
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('struktur_organisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komisi_id')->nullable()->constrained('komisi')->nullOnDelete();
            $table->string('jabatan', 150);
            $table->string('nama_pejabat', 150);
            $table->enum('tingkat', ['ketua', 'wakil_ketua', 'sekretaris', 'bendahara', 'ketua_komisi']);
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();

            $table->index(['tingkat', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('struktur_organisasi');
        Schema::dropIfExists('komisi');
    }
};