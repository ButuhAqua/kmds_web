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
        Schema::create('news_indices', function (Blueprint $table) {
            $table->id();
            $table->string('image');         // path gambar
            $table->string('title_h3');      // teks <h3>
            $table->text('caption_span');    // teks <span>
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_indices');
    }
};
