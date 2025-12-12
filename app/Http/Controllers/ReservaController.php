<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Mobiliario;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Controllers\BitacoraMovimientoController;

class ReservaController extends Controller
{
    /* ============================================================
       INDEX
       ============================================================ */
    public function index()
    {
        $todas = Reserva::with(['cliente', 'mobiliarios'])
            ->orderBy('FECHA_EVENTO', 'ASC')
            ->get();

        $reservas = Reserva::with(['cliente', 'mobiliarios'])
            ->orderBy('FECHA_EVENTO', 'ASC')
            ->paginate(10);

        $events = $todas->map(function ($r) {

            return [
                'id'    => (string) $r->ID_RESERVA,
                'title' => (string) ($r->TIPO_EVENTO . ' - ' . ($r->cliente->NOMBRE ?? '')),
                'start' => Carbon::parse($r->FECHA_EVENTO)->toDateString(),
                'color' => match ($r->ESTADO) {
                    'Confirmada' => '#28a745',
                    'Pendiente'  => '#ffc107',
                    'Cancelada'  => '#dc3545',
                    default      => '#17a2b8'
                },
                'extendedProps' => [
                    'cliente' => (string) ($r->cliente->NOMBRE ?? ''),
                    'estado'  => (string) $r->ESTADO,
                    'tipo'    => (string) $r->TIPO_EVENTO,
                ]
            ];
        });

        return view('reservas.index', compact('reservas', 'todas', 'events'));
    }



    /* ============================================================
       CREATE — Mostrar formulario
       ============================================================ */
    public function create()
    {
        $clientes    = Cliente::all();
        $mobiliarios = Mobiliario::all();

        // NUEVO: enviar fechas ocupadas al front
        $fechasOcupadas = Reserva::pluck('FECHA_EVENTO')->toArray();

        return view('reservas.create', [
            'clientes'        => $clientes,
            'mobiliarios'     => $mobiliarios,
            'fechasOcupadas'  => $fechasOcupadas
        ]);
    }



    /* ============================================================
       STORE — Crear reserva
       ============================================================ */
    public function store(Request $request)
    {
        $request->validate([
            'ID_CLIENTE'   => 'required|exists:clientes,ID_CLIENTE',
            'FECHA_EVENTO' => 'required|date|after_or_equal:today',
            'TIPO_EVENTO'  => 'required|string|max:150',
            'MONTO_TOTAL'  => 'required|numeric|min:0',
            'ESTADO'       => 'required|string|max:50',
            'mobiliarios'  => 'required|array',
        ]);

        // Validación de fecha ocupada
        if (Reserva::where('FECHA_EVENTO', $request->FECHA_EVENTO)->exists()) {
            return back()
                ->withErrors([
                    'FECHA_EVENTO' =>
                    'Esa fecha no puede seleccionarse porque ya pertenece a otra reserva.'
                ])
                ->withInput();
        }

        // Crear reserva
        $reserva = Reserva::create($request->only(
            'ID_CLIENTE', 'FECHA_EVENTO', 'TIPO_EVENTO', 'MONTO_TOTAL', 'ESTADO'
        ));

        // Asignar mobiliario
        $reserva->mobiliarios()->sync($request->mobiliarios);

        // Registrar en bitácora
        BitacoraMovimientoController::registrar(
            'reservas',
            'CREAR',
            null,
            [
                'reserva'     => $reserva->toArray(),
                'mobiliarios' => $request->mobiliarios
            ]
        );

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva creada correctamente.');
    }



    /* ============================================================
       EDIT — Mostrar formulario
       ============================================================ */
    public function edit(Reserva $reserva)
    {
        $clientes      = Cliente::all();
        $mobiliarios   = Mobiliario::all();
        $seleccionados = $reserva->mobiliarios->pluck('ID_MOBILIARIO')->toArray();

        // NUEVO: fechas ocupadas excepto la suya propia
        $fechasOcupadas = Reserva::where('ID_RESERVA', '!=', $reserva->ID_RESERVA)
                                 ->pluck('FECHA_EVENTO')
                                 ->toArray();

        return view('reservas.edit', [
            'reserva'        => $reserva,
            'clientes'       => $clientes,
            'mobiliarios'    => $mobiliarios,
            'seleccionados'  => $seleccionados,
            'fechasOcupadas' => $fechasOcupadas
        ]);
    }



    /* ============================================================
       UPDATE — Actualizar reserva
       ============================================================ */
    public function update(Request $request, Reserva $reserva)
    {
        $request->validate([
            'ID_CLIENTE'   => 'required|exists:clientes,ID_CLIENTE',
            'FECHA_EVENTO' => 'required|date|after_or_equal:today',
            'TIPO_EVENTO'  => 'required|string|max:150',
            'MONTO_TOTAL'  => 'required|numeric|min:0',
            'ESTADO'       => 'required|string|max:50',
            'mobiliarios'  => 'required|array',
        ]);

        // Validación: no permitir fechas ocupadas excepto la suya misma
        $duplicado = Reserva::where('FECHA_EVENTO', $request->FECHA_EVENTO)
            ->where('ID_RESERVA', '!=', $reserva->ID_RESERVA)
            ->exists();

        if ($duplicado) {
            return back()
                ->withErrors([
                    'FECHA_EVENTO' =>
                    'Esa fecha no puede seleccionarse porque ya pertenece a otra reserva.'
                ])
                ->withInput();
        }

        // Datos antes
        $antes = [
            'reserva'     => $reserva->toArray(),
            'mobiliarios' => $reserva->mobiliarios->pluck('ID_MOBILIARIO')->toArray()
        ];

        // Actualizar datos
        $reserva->update($request->only(
            'ID_CLIENTE', 'FECHA_EVENTO', 'TIPO_EVENTO', 'MONTO_TOTAL', 'ESTADO'
        ));

        // Mobiliarios
        $reserva->mobiliarios()->sync($request->mobiliarios);

        // Datos después
        $despues = [
            'reserva'     => $reserva->toArray(),
            'mobiliarios' => $request->mobiliarios
        ];

        // Bitácora
        BitacoraMovimientoController::registrar(
            'reservas',
            'EDITAR',
            $antes,
            $despues
        );

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }



    /* ============================================================
       DESTROY — Eliminar reserva
       ============================================================ */
    public function destroy(Reserva $reserva)
    {
        $antes = [
            'reserva'     => $reserva->toArray(),
            'mobiliarios' => $reserva->mobiliarios->pluck('ID_MOBILIARIO')->toArray()
        ];

        $reserva->mobiliarios()->detach();
        $reserva->delete();

        BitacoraMovimientoController::registrar(
            'reservas',
            'ELIMINAR',
            $antes,
            null
        );

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva eliminada correctamente.');
    }
}
