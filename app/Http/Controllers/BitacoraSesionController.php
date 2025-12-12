<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BitacoraSesion;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BitacoraSesionesExport;

class BitacoraSesionController extends Controller
{

    public static function registrarIngreso($usuario)
    {
        BitacoraSesion::create([
            'ID_USUARIO'     => $usuario->ID_USUARIO,
            'NOMBRE_USUARIO' => $usuario->USUARIO,
            'HORA_INGRESO'   => Carbon::now(),
            'HORA_SALIDA'    => null
        ]);
    }

    public static function registrarSalida()
    {
        $usuario = Auth::user();

        if ($usuario) {
            $sesion = BitacoraSesion::where('ID_USUARIO', $usuario->ID_USUARIO)
                ->whereNull('HORA_SALIDA')
                ->latest('HORA_INGRESO')
                ->first();

            if ($sesion) {
                $sesion->update(['HORA_SALIDA' => Carbon::now()]);
            }
        }
    }


    /* ==========================================================
       INDEX — LISTADO CON FILTROS
    ============================================================== */
    public function index(Request $request)
    {
        $query = BitacoraSesion::query();

     
        if ($request->filled('usuario')) {
            $query->where('ID_USUARIO', $request->usuario);
        }

   
        if ($request->filled('desde')) {
            $query->whereDate('HORA_INGRESO', '>=', $request->desde);
        }

  
        if ($request->filled('hasta')) {
            $query->whereDate('HORA_INGRESO', '<=', $request->hasta);
        }

       
        if ($request->filled('buscar')) {
            $text = $request->buscar;
            $query->where(function ($q) use ($text) {
                $q->where('NOMBRE_USUARIO', 'LIKE', "%$text%")
                    ->orWhere('ID_USUARIO', 'LIKE', "%$text%");
            });
        }

        $sesiones = $query->orderBy('HORA_INGRESO', 'desc')->paginate(20);

        return view('bitacora_sesiones.index', compact('sesiones'));
    }


    /* ==========================================================
       EXPORTAR A EXCEL
    ============================================================== */
    public function exportarExcel(Request $request)
    {
        $query = BitacoraSesion::query();


        if ($request->filled('usuario')) {
            $query->where('ID_USUARIO', $request->usuario);
        }
        if ($request->filled('desde')) {
            $query->whereDate('HORA_INGRESO', '>=', $request->desde);
        }
        if ($request->filled('hasta')) {
            $query->whereDate('HORA_INGRESO', '<=', $request->hasta);
        }
        if ($request->filled('buscar')) {
            $text = $request->buscar;
            $query->where(function ($q) use ($text) {
                $q->where('NOMBRE_USUARIO', 'LIKE', "%$text%")
                    ->orWhere('ID_USUARIO', 'LIKE', "%$text%");
            });
        }

        $datos = $query->orderBy('HORA_INGRESO', 'desc')->get();

        return Excel::download(new BitacoraSesionesExport($datos), 'bitacora_sesiones.xlsx');
    }
}
