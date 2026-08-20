<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('flats', function (Blueprint $table) {
            $table->id();
            $table->string('block_name'); 
            $table->string('flat_number'); 
            $table->string('occupancy_type')->nullable();
            $table->string('status')->default('Vacant'); 
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('owner_email')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('flats');
    }
};