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
        Schema::create('products', function (Blueprint $table) {
            $table->string('id', 50)->primary();
            $table->string('name', 255);
            $table->string('category', 100);
            $table->integer('price');
            $table->integer('old_price')->nullable();
            $table->string('icon', 100);
            $table->string('color', 50);
            $table->string('badge', 100);
            $table->text('description');
            $table->string('image', 255)->default('');
            $table->text('media')->nullable(); // Store JSON array of image/video paths
            $table->text('deliverables');      // Store JSON array of features
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
