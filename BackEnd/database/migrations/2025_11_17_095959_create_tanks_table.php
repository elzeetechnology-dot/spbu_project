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
        Schema::create('tanks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // DIUBAH: fuelType -> fuel_type
            $table->string('fuel_type'); 
            // DIUBAH: systemVolume -> system_stock (Mengikuti nama di Controller)
            $table->integer('system_stock')->default(0); 
            $table->integer('actual_stock')->default(0);
            // DIUBAH: capacityLiters -> capacity_liters
            $table->integer('capacity_liters')->default(0); 
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanks');
    }
};