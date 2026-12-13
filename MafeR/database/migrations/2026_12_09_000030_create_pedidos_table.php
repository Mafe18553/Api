<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id(); $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('estado', 20)->default('pendiente'); $table->decimal('total_cop', 14, 2)->default(0);
            $table->timestamps(); $table->index(['user_id', 'created_at']); $table->index('estado');
        });
    }
    public function down(): void { Schema::dropIfExists('pedidos'); }
};
