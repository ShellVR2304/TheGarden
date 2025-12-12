<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Mobiliario;
use App\Models\Factura;

class ReporteController extends Controller
{
    // Vista principal del menú de reportes
    public function index()
    {
        return view('reportes.index');
    }

    // ==========================
    // REPORTE DE RESERVAS
    // ==========================
    public function reporteReservas()
    {
        $reservas = Reserva::with('cliente')->get();

        return view('reportes.reservas', compact('reservas'));
    }

    // ==========================
    // REPORTE DE MOBILIARIO
    // ==========================
    public function reporteMobiliario()
    {
        $mobiliario = Mobiliario::all();

        return view('reportes.mobiliario', compact('mobiliario'));
    }

    // ==========================
    // REPORTE DE INGRESOS (FACTURAS)
    // ==========================
public function reporteFacturas()
{
    $facturas = Factura::with('reserva')->get();
    $total = $facturas->sum('MONTO_TOTAL');

    return view('reportes.facturas', compact('facturas', 'total'));
}

}
