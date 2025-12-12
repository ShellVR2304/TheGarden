<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mobiliario', function (Blueprint $table) {
            $table->id('ID_MOBILIARIO');
            $table->string('TIPO', 100);
            $table->integer('CANTIDAD');
            $table->decimal('PRECIO_UNITARIO', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('mobiliario');
    }
};
