<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobiliario extends Model
{
    protected $table = 'mobiliario';

    protected $primaryKey = 'ID_MOBILIARIO';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'TIPO',
        'CANTIDAD',
        'PRECIO_UNITARIO'
    ];
}
