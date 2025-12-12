<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BitacoraMovimientosExport implements FromCollection, WithHeadings
{
    protected $datos;

    public function __construct($datos)
    {
        $this->datos = $datos;
    }


    public function collection()
    {
        return $this->datos->map(function ($m) {

            $antes = $m->DATO_ANTES ? json_encode(json_decode($m->DATO_ANTES), JSON_UNESCAPED_UNICODE) : 'N/A';
            $despues = $m->DATO_DESPUES ? json_encode(json_decode($m->DATO_DESPUES), JSON_UNESCAPED_UNICODE) : 'N/A';

            return [
                'ID_MOVIMIENTO' => $m->ID_MOVIMIENTO,
                'ID_USUARIO'    => $m->ID_USUARIO,
                'FECHA_HORA'    => $m->FECHA_HORA,
                'TABLA'         => $m->TABLA_AFECTADA,
                'ACCION'        => $m->ACCION,
                'ANTES'         => $antes,
                'DESPUES'       => $despues,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID MOVIMIENTO',
            'ID USUARIO',
            'FECHA Y HORA',
            'TABLA',
            'ACCIÓN',
            'ANTES',
            'DESPUÉS'
        ];
    }
}
