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
        Schema::create('info_indices', function (Blueprint $table) {
            $table->id();
            $table->string('link')->nullable();
            $table->string('image');
            $table->string('title_h2');
            $table->string('description_span', 500);  // Menetapkan panjang 500 karakter
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('info_indices');
    }
};
