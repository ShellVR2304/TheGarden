<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bitacora_movimiento', function (Blueprint $table) {
            $table->id('ID_MOVIMIENTO');
            $table->unsignedBigInteger('ID_USUARIO');
            $table->string('TABLA', 100);
            $table->string('ACCION', 50);
            $table->text('DETALLES')->nullable();
            $table->timestamp('FECHA_HORA')->useCurrent();
            $table->foreign('ID_USUARIO')->references('ID_USUARIO')->on('usuarios')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('bitacora_movimiento');
    }
};
