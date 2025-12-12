<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'facturas';

    protected $primaryKey = 'ID_FACTURA';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'ID_RESERVA',
        'FECHA_EMISION',
        'MONTO_TOTAL',
        'METODO_PAGO'
    ];

    // Relación con reservas
    public function reserva()
    {
        return $this->belongsTo(Reserva::class, 'ID_RESERVA', 'ID_RESERVA');
    }
}
