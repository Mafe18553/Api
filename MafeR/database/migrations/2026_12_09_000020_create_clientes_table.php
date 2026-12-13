<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id(); $table->string('nombre', 120); $table->string('nit_o_cedula', 30)->unique();
            $table->string('telefono', 30); $table->string('departamento', 100); $table->string('ciudad', 100);
            $table->string('direccion', 180); $table->timestamps();
            $table->index(['departamento', 'ciudad']);
        });
    }
    public function down(): void { Schema::dropIfExists('clientes'); }
};
