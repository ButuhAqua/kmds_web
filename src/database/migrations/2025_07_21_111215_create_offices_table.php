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
        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->text('komitmen_mutu');   // Deskripsi komitmen mutu
            $table->string('image_office1');  // Gambar kantor pertama
            $table->string('name_office1');   // Nama kantor pertama
            $table->string('location_office1'); // Lokasi kantor pertama
            $table->text('address_office1');  // Alamat kantor pertama
            $table->string('tel_office1');     // Telp kantor pertama
            $table->string('fax_office1');     // Fax kantor pertama
            $table->string('link_ig_office1'); // Link Instagram kantor pertama
            $table->string('link_fb_office1'); // Link Facebook kantor pertama
            $table->string('link_yt_office1'); // Link YouTube kantor pertama
            $table->string('link_wa_office1'); // Link WhatsApp kantor pertama
            $table->string('image_logo_iso');  // Gambar logo ISO
            $table->string('image_office2');   // Gambar kantor kedua
            $table->string('name_office2');    // Nama kantor kedua
            $table->string('location_office2'); // Lokasi kantor kedua
            $table->text('address_office2');   // Alamat kantor kedua
            $table->string('tel_office2');      // Telp kantor kedua
            $table->string('fax_office2');      // Fax kantor kedua
            $table->string('link_ig_office2');  // Link Instagram kantor kedua
            $table->string('link_fb_office2');  // Link Facebook kantor kedua
            $table->string('link_yt_office2');  // Link YouTube kantor kedua
            $table->string('link_wa_office2');  // Link WhatsApp kantor kedua
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offices');
    }
};
