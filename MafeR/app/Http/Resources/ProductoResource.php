<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'nombre' => $this->nombre, 'sku' => $this->sku, 'descripcion' => $this->descripcion, 'categoria_id' => $this->categoria_id, 'categoria' => $this->whenLoaded('categoria', fn () => $this->categoria?->nombre), 'talla' => $this->talla, 'color' => $this->color, 'precio_cop' => (float) $this->precio_cop, 'stock' => $this->stock, 'activo' => (bool) $this->activo, 'created_at' => $this->created_at?->toISOString()];
    }
}
