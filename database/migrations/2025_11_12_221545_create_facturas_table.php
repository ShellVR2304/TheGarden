<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id('ID_FACTURA');
            $table->unsignedBigInteger('ID_RESERVA');
            $table->date('FECHA_EMISION');
            $table->decimal('MONTO_TOTAL', 10, 2);
            $table->string('METODO_PAGO', 50);
            $table->foreign('ID_RESERVA')->references('ID_RESERVA')->on('reservas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('facturas');
    }
};
