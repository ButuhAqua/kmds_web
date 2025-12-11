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
        Schema::create('commisioners', function (Blueprint $table) {
            $table->id();
            $table->string('division')->nullable();
            $table->string('image'); // Disimpan di storage/public
            $table->string('name');
            $table->string('jabatan');
            $table->text('short_description');
            $table->text('previous_positions');
            $table->json('position_period'); // JSON berisi daftar riwayat jabatan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commisioners');
    }
};
