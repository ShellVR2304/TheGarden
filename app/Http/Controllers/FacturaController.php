<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Reserva;
use Illuminate\Http\Request;
use App\Http\Controllers\BitacoraMovimientoController;

class FacturaController extends Controller
{
    public function index()
    {
        // Facturas paginadas para la vista principal
        $facturas = Factura::with('reserva')
            ->orderBy('FECHA_EMISION', 'desc')
            ->paginate(10);

        
        $todos = Factura::with('reserva')
            ->orderBy('FECHA_EMISION', 'desc')
            ->get();

        return view('facturas.index', compact('facturas', 'todos'));
    }

    public function create()
    {
        $reservas = Reserva::orderBy('ID_RESERVA')->get();
        return view('facturas.create', compact('reservas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ID_RESERVA'    => 'required|exists:reservas,ID_RESERVA',
            'FECHA_EMISION' => 'required|date',
            'MONTO_TOTAL'   => 'required|numeric|min:0',
            'METODO_PAGO'   => 'required|string|max:50'
        ]);

        // Crear factura
        $nuevaFactura = Factura::create($request->all());

        // Registrar movimiento en bitácora (CREAR)
        BitacoraMovimientoController::registrar(
            'facturas',
            'CREAR',
            null,
            $nuevaFactura
        );

        return redirect()
            ->route('facturas.index')
            ->with('success', 'Factura registrada correctamente.');
    }

    public function edit(Factura $factura)
    {
        $reservas = Reserva::orderBy('ID_RESERVA')->get();
        return view('facturas.edit', compact('factura', 'reservas'));
    }

    public function update(Request $request, Factura $factura)
    {
        $request->validate([
            'ID_RESERVA'    => 'required|exists:reservas,ID_RESERVA',
            'FECHA_EMISION' => 'required|date',
            'MONTO_TOTAL'   => 'required|numeric|min:0',
            'METODO_PAGO'   => 'required|string|max:50'
        ]);

        // Guardar datos antes
        $antes = $factura->replicate();

        // Actualizar factura
        $factura->update($request->all());

        // Registrar en bitácora (EDITAR)
        BitacoraMovimientoController::registrar(
            'facturas',
            'EDITAR',
            $antes,
            $factura
        );

        return redirect()
            ->route('facturas.index')
            ->with('success', 'Factura actualizada correctamente.');
    }

    public function destroy(Factura $factura)
    {
        // Guardar datos antes de eliminar
        $antes = $factura->replicate();

        // Eliminar factura
        $factura->delete();

        // Registrar movimiento en bitácora (ELIMINAR)
        BitacoraMovimientoController::registrar(
            'facturas',
            'ELIMINAR',
            $antes,
            null
        );

        return redirect()
            ->route('facturas.index')
            ->with('success', 'Factura eliminada correctamente.');
    }
}
