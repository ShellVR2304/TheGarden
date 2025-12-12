<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';

    protected $primaryKey = 'ID_ROL';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'NOMBRE',
        'DESCRIPCION'
    ];
}
