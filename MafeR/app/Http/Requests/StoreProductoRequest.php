<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'sku' => ['required', 'string', 'max:40', 'unique:productos,sku'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'talla' => ['nullable', 'string', 'max:10'],
            'color' => ['nullable', 'string', 'max:30'],
            'precio_cop' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}
