<?php

namespace App\Http\Requests;

use App\Models\Categoria;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        $categoria = $this->route('categoria');
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:80', Rule::unique('categorias', 'nombre')->ignore($categoria?->id)],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'clima_ideal' => ['sometimes', 'required', Rule::in(Categoria::CLIMAS)],
            'activa' => ['sometimes', 'boolean'],
        ];
    }
}
