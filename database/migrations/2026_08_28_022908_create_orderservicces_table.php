<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('orderservicces', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('order_id');
        $table->unsignedBigInteger('service_id');
        $table->timestamps();

        $table->foreign('order_id')
            ->references('id')
            ->on('orders')
            ->cascadeOnDelete();

        $table->foreign('service_id')
            ->references('id')
            ->on('addservives')
            ->cascadeOnDelete();
    });
}

public function down()
{
    Schema::dropIfExists('orderservicces');
}};
