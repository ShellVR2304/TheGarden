<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vista extends Model
{
    protected $table = 'vistas';
    protected $primaryKey = 'ID_VISTA';
    protected $fillable = ['NOMBRE'];

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'rol_vista', 'vista_id', 'rol_id', 'ID_VISTA', 'ID_ROL');
    }
}
