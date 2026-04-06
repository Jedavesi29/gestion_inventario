<?php

namespace App\Modules\Empresa\Requests;

use App\Modules\Empresa\Models\Empresa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;

class UpsertEmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $logoRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        $faviconRules = ['nullable', 'file', 'extensions:ico', 'max:1024'];

        if (Schema::hasTable('empresa') && Empresa::query()->doesntExist()) {
            array_unshift($logoRules, 'required');
        }

        return [
            'nit' => ['required', 'string', 'max:50'],
            'razon_social' => ['required', 'string', 'max:255'],
            'nombre_propietario' => ['required', 'string', 'max:255'],
            'celular' => ['required', 'string', 'max:30'],
            'correo' => ['required', 'email', 'max:255'],
            'logo' => $logoRules,
            'favicon' => $faviconRules,
        ];
    }

    public function messages(): array
    {
        return [
            'favicon.extensions' => 'El favicon debe ser un archivo con extensión .ico.',
            'favicon.max' => 'El favicon no puede superar 1 MB.',
        ];
    }
}
