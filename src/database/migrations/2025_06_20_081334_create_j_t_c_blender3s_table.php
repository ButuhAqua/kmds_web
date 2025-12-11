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
        Schema::create('j_t_c_blender3s', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('feature_of_product');
            $table->string('product_dimensions')->nullable();
            $table->string('packing')->nullable();
            $table->text('product_specification')->nullable();
            $table->string('image1')->nullable();
            $table->string('image2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('j_t_c_blender3s');
    }
};
