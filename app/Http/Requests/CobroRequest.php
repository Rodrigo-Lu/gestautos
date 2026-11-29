<?php

namespace App\Http\Requests;

use App\Enums\TipoPago;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CobroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->esInterno() ?? false;
    }

    public function rules(): array
    {
        return [
            'monto'             => ['required', 'numeric', 'min:1'],
            'forma_pago'        => ['required', new Enum(TipoPago::class)],
            'referencia_pago'   => ['required_if:forma_pago,TRANSFERENCIA,TARJETA', 'nullable', 'string', 'max:100'],
            'entidad_pago'      => ['nullable', 'string', 'max:100'],
            'ultimos_digitos_tarjeta' => ['nullable', 'required_if:forma_pago,TARJETA', 'digits:4'],
        ];
    }

    public function messages(): array
    {
        return [
            'monto.min' => 'El monto cobrado debe ser mayor a cero.',
            'referencia_pago.required_if' => 'Indica el número de referencia o autorización del pago.',
            'ultimos_digitos_tarjeta.required_if' => 'Indica los últimos 4 dígitos de la tarjeta.',
        ];
    }
}
