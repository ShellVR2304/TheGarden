<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BitacoraMovimiento;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class BitacoraMovimientoController extends Controller
{
 
    public static function registrar($tabla, $accion, $antes = null, $despues = null)
    {
    
        $datoAntes   = $antes ? json_encode($antes) : null;
        $datoDespues = $despues ? json_encode($despues) : null;

        BitacoraMovimiento::create([
            'ID_USUARIO'     => Auth::id(),
            'FECHA_HORA'     => Carbon::now(),
            'TABLA_AFECTADA' => $tabla,
            'ACCION'         => $accion,
            'DATO_ANTES'     => $datoAntes,
            'DATO_DESPUES'   => $datoDespues
        ]);
    }

    /* --------------------------------------------------
       Lista de movimientos con filtros combinables
       -------------------------------------------------- */
    public function index(Request $request)
    {
        $query = BitacoraMovimiento::query();

        // Filtro por ID de usuario
        if ($request->filled('usuario')) {
            $query->where('ID_USUARIO', $request->usuario);
        }

        // Filtro por acción (LIKE para que sea flexible)
        if ($request->filled('accion')) {
            $query->where('ACCION', 'LIKE', '%' . $request->accion . '%');
        }

        // Filtro por tabla afectada
        if ($request->filled('tabla')) {
            $query->where('TABLA_AFECTADA', 'LIKE', '%' . $request->tabla . '%');
        }

        // Filtro por rango de fechas
        if ($request->filled('desde')) {
            $query->whereDate('FECHA_HORA', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('FECHA_HORA', '<=', $request->hasta);
        }

        // Buscador global
        if ($request->filled('buscar')) {
            $text = $request->buscar;

            $query->where(function ($q) use ($text) {
                $q->where('ACCION', 'LIKE', "%$text%")
                    ->orWhere('TABLA_AFECTADA', 'LIKE', "%$text%")
                    ->orWhere('DATO_ANTES', 'LIKE', "%$text%")
                    ->orWhere('DATO_DESPUES', 'LIKE', "%$text%");
            });
        }

        $movimientos = $query->orderBy('FECHA_HORA', 'desc')->paginate(20);

        return view('bitacora_movimientos.index', compact('movimientos'));
    }

    public function exportarExcel(Request $request)
{
    $query = BitacoraMovimiento::query();

    // Reaplica filtros
    if ($request->filled('usuario')) $query->where('ID_USUARIO', $request->usuario);
    if ($request->filled('accion')) $query->where('ACCION', 'LIKE', "%{$request->accion}%");
    if ($request->filled('tabla')) $query->where('TABLA_AFECTADA', 'LIKE', "%{$request->tabla}%");
    if ($request->filled('desde')) $query->whereDate('FECHA_HORA', '>=', $request->desde);
    if ($request->filled('hasta')) $query->whereDate('FECHA_HORA', '<=', $request->hasta);
    if ($request->filled('buscar')) {
        $q = $request->buscar;
        $query->where(function($x) use ($q) {
            $x->where('ACCION', 'LIKE', "%$q%")
              ->orWhere('TABLA_AFECTADA','LIKE', "%$q%")
              ->orWhere('DATO_ANTES', 'LIKE', "%$q%")
              ->orWhere('DATO_DESPUES','LIKE', "%$q%");
        });
    }

    $datos = $query->orderBy('FECHA_HORA','desc')->get();

    return Excel::download(new \App\Exports\BitacoraMovimientosExport($datos), 'bitacora_movimientos.xlsx');
}

}
