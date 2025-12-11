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
        Schema::create('subdistributors', function (Blueprint $table) {
            $table->id();
            $table->string('kota'); // Kota
            $table->string('nama_pt'); // Nama PT
            $table->text('alamat'); // Alamat
            $table->string('nomor_telp1'); // Nomor telepon 1
            $table->string('nomor_telp2')->nullable(); // Nomor telepon 2 (optional)
            $table->string('email1'); // Email 1
            $table->string('email2')->nullable(); // Email 2 (optional)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subdistributors');
    }
};
