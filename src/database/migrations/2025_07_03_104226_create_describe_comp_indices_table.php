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
        Schema::create('describe_comp_indices', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('title_h3');
            $table->string('subtitle_h4');
            $table->text('description_p');
            $table->string('link_ig')->nullable();
            $table->string('link_fb')->nullable();
            $table->string('link_yt')->nullable();
            $table->string('link_wa')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('describe_comp_indices');
    }
};
