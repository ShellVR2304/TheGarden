<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bitacora_sesion', function (Blueprint $table) {
            $table->id('ID_SESION');
            $table->unsignedBigInteger('ID_USUARIO');
            $table->date('FECHA');
            $table->time('HORA_ENTRADA');
            $table->time('HORA_SALIDA')->nullable();
            $table->foreign('ID_USUARIO')->references('ID_USUARIO')->on('usuarios')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('bitacora_sesion');
    }
};
