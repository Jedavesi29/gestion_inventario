<?php

namespace App\Modules\Egresos\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEgresoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descripcion' => ['required', 'string', 'max:500'],
            'fecha'       => ['required', 'date'],
            'valor'       => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'descripcion.required' => 'La descripción es obligatoria.',
            'fecha.required'       => 'La fecha es obligatoria.',
            'valor.required'       => 'El valor es obligatorio.',
            'valor.numeric'        => 'El valor debe ser numérico.',
            'valor.gt'             => 'El valor debe ser mayor a 0.',
        ];
    }
}
