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
        Schema::create('projects', function (Blueprint $table) {
            $table->string('id', 50)->primary();
            $table->string('title', 255);
            $table->string('tag', 255);
            $table->text('desc_text');
            $table->string('icon', 100);
            $table->string('color', 50);
            $table->string('category_tag', 50);
            $table->string('badge', 100);
            $table->text('tech');            // Store JSON array of technology chips
            $table->text('specs');           // Store JSON key-value array of specifications
            $table->text('flow');            // Store workflow textual description
            $table->text('media')->nullable(); // Store JSON array of project media URLs/files
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
