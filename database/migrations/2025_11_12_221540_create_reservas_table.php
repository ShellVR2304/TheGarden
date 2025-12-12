<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id('ID_RESERVA');
            $table->unsignedBigInteger('ID_CLIENTE');
            $table->date('FECHA_EVENTO');
            $table->time('HORA_INICIO');
            $table->time('HORA_FIN');
            $table->string('TIPO_EVENTO', 150);
            $table->decimal('MONTO_TOTAL', 10, 2)->nullable();
            $table->string('ESTADO', 50)->default('Pendiente');
            $table->foreign('ID_CLIENTE')->references('ID_CLIENTE')->on('clientes')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('reservas');
    }
};
