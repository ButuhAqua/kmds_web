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
        Schema::create('companys_prospectuses', function (Blueprint $table) {
            $table->id();
            $table->string('big_title');     // Judul besar (h3 class besar)
            $table->string('small_title');   // Judul kecil (h3 class kecil)
            $table->text('description');     // Deskripsi untuk <p>
            $table->string('file_path')->nullable();      // Path untuk download dokumen
            $table->string('download_title'); // teks untuk bagian download dokumennya
            $table->string('image_path');     // Path untuk gambar di kiri
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companys_prospectuses');
    }
};
