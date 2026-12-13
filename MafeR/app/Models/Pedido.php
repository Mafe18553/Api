<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = ['cliente_id', 'user_id', 'estado', 'total_cop'];
    protected function casts(): array { return ['total_cop' => 'decimal:2']; }
    public function cliente(): BelongsTo { return $this->belongsTo(Cliente::class); }
    public function vendedor(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function detalles(): HasMany { return $this->hasMany(DetallePedido::class); }
}
