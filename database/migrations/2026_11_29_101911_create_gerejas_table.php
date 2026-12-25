<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gerejas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_gereja', 150);
            $table->string('slug', 170)->unique();
            $table->string('nama_gembala', 150)->nullable();
            $table->text('alamat')->nullable();
            $table->text('informasi_singkat')->nullable();
            $table->text('sejarah_singkat')->nullable();
            $table->string('foto')->nullable();
            $table->integer('jumlah_jemaat_manual')->default(0)->comment('Cadangan jika data jemaat belum diinput detail');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('nama_gereja');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gerejas');
    }
};