<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('ID_CLIENTE');
            $table->string('NOMBRE', 150);
            $table->string('TELEFONO', 50)->nullable();
            $table->string('CORREO', 150)->nullable();
            $table->string('DIRECCION', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('clientes');
    }
};
