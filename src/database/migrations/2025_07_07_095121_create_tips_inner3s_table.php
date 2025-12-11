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
        Schema::create('tips_inner3s', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('capacity')->nullable();
            $table->string('ingredients')->nullable();
            $table->string('garnish')->nullable();
            $table->string('instruction')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tips_inner3s');
    }
};
