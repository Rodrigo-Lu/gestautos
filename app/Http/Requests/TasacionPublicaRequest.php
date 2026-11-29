<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TasacionPublicaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_contacto'   => ['required', 'string', 'max:120'],
            'telefono_contacto' => ['required', 'string', 'max:30'],
            'marca'             => ['required', 'string', 'max:60'],
            'modelo'            => ['required', 'string', 'max:60'],
            'anio'              => ['required', 'integer', 'min:1950', 'max:'.(date('Y') + 1)],
            'kilometraje'       => ['required', 'integer', 'min:0', 'max:2000000'],
            'observaciones'     => ['nullable', 'string', 'max:1000'],
            'fotos'             => ['required', 'array:motor,frente,costado_izquierdo,costado_derecho,interior,tablero'],
            'fotos.motor'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fotos.frente'      => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fotos.costado_izquierdo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fotos.costado_derecho'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fotos.interior'    => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fotos.tablero'     => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'fotos.*.required' => 'Adjunta una foto para cada parte del vehículo solicitada.',
            'fotos.*.image' => 'Cada archivo debe ser una imagen.',
            'fotos.*.mimes' => 'Las fotos deben estar en formato JPG, PNG o WEBP.',
            'fotos.*.max' => 'Cada foto puede pesar hasta 4 MB.',
        ];
    }
}
