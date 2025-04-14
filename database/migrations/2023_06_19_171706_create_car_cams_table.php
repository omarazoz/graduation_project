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
        Schema::create('car_cams', function (Blueprint $table) {
            $table->id(); // Add auto-incrementing id column
            $table->string('car_cams_ip')->unique();
            $table->string('car_number');
            $table->string('color');
            $table->string('type');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_cams');
    }
};
