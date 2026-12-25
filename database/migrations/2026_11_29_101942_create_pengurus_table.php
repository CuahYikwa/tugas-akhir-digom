<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gereja_id')->constrained('gerejas')->cascadeOnDelete();
            $table->string('nama_pengurus', 150);
            $table->string('jabatan', 120);
            $table->string('periode', 50)->default('2025 - 2030');
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();

            $table->index(['gereja_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengurus');
    }
};