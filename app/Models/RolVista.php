<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolVista extends Model
{
    protected $table = 'rol_vista';
    public $timestamps = false;

    protected $fillable = [
        'rol_id',
        'vista_id'
    ];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id', 'ID_ROL');
    }

    public function vista()
    {
        return $this->belongsTo(Vista::class, 'vista_id', 'ID_VISTA');
    }
}
