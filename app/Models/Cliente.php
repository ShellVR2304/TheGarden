<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    
    // PK correcta según tu tabla real
    protected $primaryKey = 'ID_CLIENTE';

    // Uso de autoincremento
    public $incrementing = true;

    // Tipo correcto del PK
    protected $keyType = 'int';

    // Campos asignables
    protected $fillable = [
        'NOMBRE',
        'TELEFONO',
        'CORREO',
        'DIRECCION'
    ];
}
