<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePedidoEstadoRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return ['estado' => ['required', 'string', Rule::in(['pendiente', 'confirmado', 'despachado', 'cancelado'])]];
    }
}
