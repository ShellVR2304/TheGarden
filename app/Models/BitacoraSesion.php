<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BitacoraSesion extends Model
{
    protected $table = 'bitacora_sesion';
    protected $primaryKey = 'ID_SESION';
    public $timestamps = false;

    protected $fillable = [
        'ID_USUARIO',
        'NOMBRE_USUARIO',
        'HORA_INGRESO',
        'HORA_SALIDA'
    ];
}
