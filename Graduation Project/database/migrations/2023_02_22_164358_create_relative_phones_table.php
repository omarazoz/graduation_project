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
        Schema::create('relative_phones', function (Blueprint $table) {
            $table->string('phone',11);
            // $table->unsignedBigInteger('user_id');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->primary(array('phone', 'user_id'));
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('relative_phones');
    }
};
