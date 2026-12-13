<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); $table->string('nombre', 120); $table->string('sku', 40)->unique();
            $table->text('descripcion')->nullable();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->string('talla', 10)->nullable(); $table->string('color', 30)->nullable();
            $table->decimal('precio_cop', 14, 2);
            $table->unsignedInteger('stock')->default(0); $table->boolean('activo')->default(true); $table->timestamps();
            $table->index(['activo', 'nombre']);
        });
    }
    public function down(): void { Schema::dropIfExists('productos'); }
};
