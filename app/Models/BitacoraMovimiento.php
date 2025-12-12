<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BitacoraMovimiento extends Model
{
    protected $table = 'bitacora_movimiento';
    protected $primaryKey = 'ID_MOVIMIENTO';
    public $timestamps = false;

    protected $fillable = [
        'ID_USUARIO',
        'FECHA_HORA',
        'TABLA_AFECTADA',
        'ACCION',
        'DATO_ANTES',
        'DATO_DESPUES'
    ];
}
