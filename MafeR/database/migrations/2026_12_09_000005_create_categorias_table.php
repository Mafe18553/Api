<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id(); $table->string('nombre', 80)->unique(); $table->text('descripcion')->nullable();
            // Clima para el que se recomienda la categoría: frio, templado, calido o lluvia.
            $table->string('clima_ideal', 15)->default('templado');
            $table->boolean('activa')->default(true); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('categorias'); }
};
