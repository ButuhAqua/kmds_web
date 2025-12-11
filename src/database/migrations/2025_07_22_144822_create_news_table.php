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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('event_year');              // Tahun event
            $table->string('event_name');              // Nama event
            $table->text('event_schedule');            // Waktu pelaksanaan event
            $table->string('ig_text')->nullable();    // Teks kustom Instagram
            $table->string('ig_link')->nullable();    // Link Instagram
            $table->string('regis_text')->nullable(); // Teks kustom untuk registrasi
            $table->string('regis_link')->nullable(); // Link registrasi
            $table->string('rr_text')->nullable();    // Teks kustom R&R
            $table->string('rr_link')->nullable();    // Link R&R
            $table->string('recipe_text')->nullable(); // Teks kustom recipe
            $table->string('recipe_link')->nullable(); // Link recipe
            $table->string('download_text')->nullable(); // Teks kustom download
            $table->string('download_link')->nullable(); // Link/file untuk download
            $table->string('cover_image')->nullable(); // Gambar cover
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
