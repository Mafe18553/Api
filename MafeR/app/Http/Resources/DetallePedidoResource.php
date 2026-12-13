<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetallePedidoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'producto' => ['id' => $this->producto?->id, 'nombre' => $this->producto?->nombre, 'sku' => $this->producto?->sku], 'cantidad' => $this->cantidad, 'precio_unitario' => (float) $this->precio_unitario, 'subtotal_cop' => round((float) $this->precio_unitario * $this->cantidad, 2)];
    }
}
