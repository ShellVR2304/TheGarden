<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mobiliario_reserva', function (Blueprint $table) {
            $table->id('ID');
            $table->unsignedBigInteger('ID_RESERVA');
            $table->unsignedBigInteger('ID_MOBILIARIO');
            $table->integer('CANTIDAD_USADA');
            $table->foreign('ID_RESERVA')->references('ID_RESERVA')->on('reservas')->onDelete('cascade');
            $table->foreign('ID_MOBILIARIO')->references('ID_MOBILIARIO')->on('mobiliario')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('mobiliario_reserva');
    }
};
