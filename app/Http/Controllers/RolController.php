<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Vista;
use App\Models\RolVista;
use Illuminate\Http\Request;
use App\Http\Controllers\BitacoraMovimientoController;

class RolController extends Controller
{
    public function index()
    {
        // Roles paginados
        $roles = Rol::orderBy('NOMBRE')->paginate(10);

        // Todos los roles para buscador dinámico
        $todos = Rol::orderBy('NOMBRE')->get();

        return view('roles.index', compact('roles', 'todos'));
    }

    public function create()
    {
        $vistas = Vista::orderBy('NOMBRE')->get();
        return view('roles.create', compact('vistas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NOMBRE'      => 'required|string|max:100',
            'DESCRIPCION' => 'nullable|string|max:255',
            'vistas'      => 'required|array',
        ]);

        // ================================
        // 1. Crear el rol
        // ================================
        $rol = Rol::create([
            'NOMBRE'      => $request->NOMBRE,
            'DESCRIPCION' => $request->DESCRIPCION
        ]);

        // ================================
        // 2. Crear permisos en rol_vista
        // ================================
        foreach ($request->vistas as $vistaID) {
            RolVista::create([
                'rol_id'   => $rol->ID_ROL,
                'vista_id' => $vistaID
            ]);
        }

        // ================================
        // Registrar en la bitácora (CREAR)
        // ================================
        $despues = [
            'rol'     => $rol->toArray(),
            'vistas'  => $request->vistas
        ];

        BitacoraMovimientoController::registrar(
            'roles',
            'CREAR',
            null,
            $despues
        );

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol creado correctamente con permisos.');
    }

    public function edit(Rol $role)
    {
        $vistas = Vista::all();

        $permisosActuales = RolVista::where('rol_id', $role->ID_ROL)
            ->pluck('vista_id')
            ->toArray();

        return view('roles.edit', [
            'rol'              => $role,
            'vistas'           => $vistas,
            'permisosActuales' => $permisosActuales
        ]);
    }

    public function update(Request $request, Rol $role)
    {
        $request->validate([
            'NOMBRE'      => 'required|string|max:100',
            'DESCRIPCION' => 'nullable|string|max:255',
            'vistas'      => 'required|array'
        ]);

        // ======================================================
        // Guardar datos ANTES de modificar (para bitácora)
        // ======================================================
        $antes = [
            'rol'     => $role->toArray(),
            'vistas'  => RolVista::where('rol_id', $role->ID_ROL)
                ->pluck('vista_id')
                ->toArray()
        ];

        // ======================================================
        // 1. Actualizar datos del rol
        // ======================================================
        $role->update([
            'NOMBRE'      => $request->NOMBRE,
            'DESCRIPCION' => $request->DESCRIPCION
        ]);

        // ======================================================
        // 2. Eliminar permisos anteriores
        // ======================================================
        RolVista::where('rol_id', $role->ID_ROL)->delete();

        // ======================================================
        // 3. Insertar nuevos permisos
        // ======================================================
        foreach ($request->vistas as $vistaID) {
            RolVista::create([
                'rol_id'   => $role->ID_ROL,
                'vista_id' => $vistaID
            ]);
        }

        // ======================================================
        // Datos después (para bitácora)
        // ======================================================
        $despues = [
            'rol'     => $role->toArray(),
            'vistas'  => $request->vistas
        ];

        // ======================================================
        // Registrar movimiento (EDITAR)
        // ======================================================
        BitacoraMovimientoController::registrar(
            'roles',
            'EDITAR',
            $antes,
            $despues
        );

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol actualizado con permisos.');
    }

    public function destroy(Rol $role)
    {
        // ======================================================
        // Guardar datos ANTES (para bitácora)
        // ======================================================
        $antes = [
            'rol'     => $role->toArray(),
            'vistas'  => RolVista::where('rol_id', $role->ID_ROL)
                ->pluck('vista_id')
                ->toArray()
        ];

        // Eliminar permisos asociados
        RolVista::where('rol_id', $role->ID_ROL)->delete();

        // Eliminar rol
        $role->delete();

        // ======================================================
        // Registrar movimiento (ELIMINAR)
        // ======================================================
        BitacoraMovimientoController::registrar(
            'roles',
            'ELIMINAR',
            $antes,
            null
        );

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol eliminado correctamente.');
    }
}
