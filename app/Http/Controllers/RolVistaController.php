<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Vista;
use App\Models\RolVista;
use Illuminate\Http\Request;

class RolVistaController extends Controller
{
    public function index()
    {
        $roles = Rol::all();
        $vistas = Vista::all();
        $permisos = RolVista::all();

        return view('rol_vista.index', compact('roles', 'vistas', 'permisos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rol_id' => 'required|exists:roles,ID_ROL',
            'vista_id' => 'required|exists:vistas,ID_VISTA',
        ]);

        // Evitar duplicados
        $existe = RolVista::where('rol_id', $request->rol_id)
            ->where('vista_id', $request->vista_id)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Este permiso ya existe.');
        }

        RolVista::create($request->all());

        return back()->with('success', 'Permiso agregado correctamente.');
    }

    public function destroy($id)
    {
        RolVista::findOrFail($id)->delete();

        return back()->with('success', 'Permiso eliminado.');
    }
}
