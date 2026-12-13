<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'nit_o_cedula' => ['required', 'string', 'max:30', 'unique:clientes,nit_o_cedula'],
            'telefono' => ['required', 'string', 'max:30'],
            'departamento' => ['required', 'string', 'max:100'],
            'ciudad' => ['required', 'string', 'max:100'],
            'direccion' => ['required', 'string', 'max:180'],
        ];
    }
}
