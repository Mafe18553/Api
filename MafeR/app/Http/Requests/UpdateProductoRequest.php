<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        $producto = $this->route('producto');
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:120'],
            'sku' => ['sometimes', 'required', 'string', 'max:40', Rule::unique('productos', 'sku')->ignore($producto?->id)],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'talla' => ['nullable', 'string', 'max:10'],
            'color' => ['nullable', 'string', 'max:30'],
            'precio_cop' => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}
