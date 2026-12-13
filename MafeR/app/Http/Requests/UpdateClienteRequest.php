<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        $cliente = $this->route('cliente');
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:120'],
            'nit_o_cedula' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('clientes', 'nit_o_cedula')->ignore($cliente?->id)],
            'telefono' => ['sometimes', 'required', 'string', 'max:30'],
            'departamento' => ['sometimes', 'required', 'string', 'max:100'],
            'ciudad' => ['sometimes', 'required', 'string', 'max:100'],
            'direccion' => ['sometimes', 'required', 'string', 'max:180'],
        ];
    }
}
