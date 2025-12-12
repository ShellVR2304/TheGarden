<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('ID_USUARIO');
            $table->string('USUARIO', 100)->unique();
            $table->string('CONTRASEÑA');
            $table->string('NOMBRE', 150);
            $table->string('EMAIL', 150)->nullable();
            $table->unsignedBigInteger('ID_ROL');
            $table->foreign('ID_ROL')->references('ID_ROL')->on('roles')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('usuarios');
    }
};
