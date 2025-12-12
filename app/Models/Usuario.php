<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'ID_USUARIO';
    protected $fillable = ['USUARIO','password','NOMBRE','EMAIL','ID_ROL'];
    protected $hidden = ['password'];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'ID_ROL');
    }

    // Acceso a vistas a través del rol
    public function vistas()
    {
        return $this->rol->vistas();
    }
}
