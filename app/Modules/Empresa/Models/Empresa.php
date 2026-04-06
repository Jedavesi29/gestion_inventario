<?php

namespace App\Modules\Empresa\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresa';

    protected $fillable = [
        'nit',
        'razon_social',
        'nombre_propietario',
        'celular',
        'correo',
        'logo',
        'favicon',
    ];
}
