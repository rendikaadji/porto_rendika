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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('short_name', 50);
            $table->string('role', 150);
            $table->string('email', 100);
            $table->string('avatar', 255)->default('assets/pp.jpeg');
            $table->text('bio');
            $table->string('cv_name', 255)->default('CV_Rendika_Adji_Putra.pdf');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
