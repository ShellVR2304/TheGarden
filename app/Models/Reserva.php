<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'reservas';
    protected $primaryKey = 'ID_RESERVA';
    public $incrementing = true;

    protected $fillable = [
        'ID_CLIENTE',
        'FECHA_EVENTO',
        'TIPO_EVENTO',
        'MONTO_TOTAL',
        'ESTADO'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'ID_CLIENTE');
    }

    public function mobiliarios()
    {
        return $this->belongsToMany(
            Mobiliario::class,
            'mobiliario_reserva',
            'ID_RESERVA',
            'ID_MOBILIARIO'
        );
    }
}
