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
        Schema::create('contact_offices', function (Blueprint $table) {
            $table->id();
            $table->string('office_name'); // Nama kantor
            $table->text('address'); // Alamat
            $table->string('working_hours'); // Waktu kerja
            $table->string('office_phone'); // Nomor telepon kantor
            $table->string('retail_phone'); // Nomor telepon retail
            $table->string('email'); // Email
            $table->string('tokped_link'); // Link Tokopedia
            $table->string('whatsapp_number'); // Nomor WhatsApp
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_offices');
    }
};
