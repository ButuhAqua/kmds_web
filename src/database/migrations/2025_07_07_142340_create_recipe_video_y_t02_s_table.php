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
        Schema::create('recipe_video_y_t02_s', function (Blueprint $table) {
            $table->id();
            $table->string('link_youtube');   // untuk iframe dan href
            $table->string('title_h3');       // untuk <h3>
            $table->string('caption_span');   // untuk <span>
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipe_video_y_t02_s');
    }
};
