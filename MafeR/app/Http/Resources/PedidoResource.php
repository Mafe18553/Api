<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'cliente' => $this->whenLoaded('cliente', fn () => ['id' => $this->cliente->id, 'nombre' => $this->cliente->nombre, 'telefono' => $this->cliente->telefono, 'ciudad' => $this->cliente->ciudad]),
            'vendedor' => $this->whenLoaded('vendedor', fn () => ['id' => $this->vendedor->id, 'nombre' => $this->vendedor->name]),
            'estado' => $this->estado,
            'total_cop' => (float) $this->total_cop,
            'detalles' => DetallePedidoResource::collection($this->whenLoaded('detalles')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
