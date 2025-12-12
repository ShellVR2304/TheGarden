<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BitacoraSesionesExport implements FromView
{
    public $sesiones;

    public function __construct($sesiones)
    {
        $this->sesiones = $sesiones;
    }

    public function view(): View
    {
        return view('exports.bitacora_sesiones_excel', [
            'sesiones' => $this->sesiones
        ]);
    }
}
