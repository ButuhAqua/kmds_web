<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('c_s_r_information', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_csr');
            $table->string('judul_csr');
            $table->text('deskripsi');
            $table->string('gambar_utama');     // gambar pertama
            $table->string('gambar_pendukung'); // gambar kedua
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('c_s_r_information');
    }
};
