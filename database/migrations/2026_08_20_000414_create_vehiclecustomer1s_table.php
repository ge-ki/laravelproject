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
        Schema::create('vehiclecustomer1s', function (Blueprint $table) {
            $table->id();
                $table->unsignedBigInteger('customer_id');

             $table->string('vehicle_year');
            $table->string('vehicle_make');
             $table->string('vehicle_model');
            $table->string('vehicle_tag');
             $table->string('vehicle_serial');
            $table->string('vehicle_color');
            $table->string('vehicle_mileage');
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiclecustomer1s');
    }
};
