<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RolVista;
use App\Models\Vista;

class CheckRoleView
{
    public function handle(Request $request, Closure $next, string $vistaName)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $idRol = Auth::user()->ID_ROL;

        // Buscar la vista por nombre en la tabla vistas
        $vista = Vista::where('NOMBRE', $vistaName)->first();

        if (!$vista) {
            return abort(404, "La vista '$vistaName' no existe en la tabla vistas.");
        }

        // Revisar si ese rol tiene permiso
        $permitido = RolVista::where('rol_id', $idRol)
            ->where('vista_id', $vista->ID_VISTA)
            ->exists();

        if (!$permitido) {
            return abort(403, "No tienes permiso para acceder a este módulo.");
        }

        return $next($request);
    }
}
