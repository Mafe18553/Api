<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use HasFactory;

    public const CLIMAS = ['frio', 'templado', 'calido', 'lluvia'];

    protected $fillable = ['nombre', 'descripcion', 'clima_ideal', 'activa'];
    protected function casts(): array { return ['activa' => 'boolean']; }
    public function productos(): HasMany { return $this->hasMany(Producto::class); }
}
