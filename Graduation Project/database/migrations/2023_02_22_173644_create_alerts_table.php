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
        Schema::create('alerts', function (Blueprint $table) {
            $table->string('cams_ip');
            $table->foreign('cams_ip')->references('car_cams_ip')->on('car_cams')->cascadeOnDelete();
            $table->foreignId('watcher_id')->references('id')->on('watchers')->cascadeOnDelete();                            
            $table->double('lat');
            $table->double('long');
            $table->primary(array('cams_ip', 'watcher_id'));   
            $table->timestamps();
        });

      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
