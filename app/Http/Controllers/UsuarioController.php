<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Vista;
use Illuminate\Http\Request;
use App\Http\Controllers\BitacoraMovimientoController;

class UsuarioController extends Controller
{
    /* ============================================================
       MOSTRAR FORMULARIO DE CREACIÓN
    ============================================================ */
    public function create()
    {
        $roles = Rol::all();
        $vistas = Vista::all();
        return view('usuarios.create', compact('roles','vistas'));
    }


    /* ============================================================
       GUARDAR NUEVO USUARIO
    ============================================================ */
    public function store(Request $request)
    {
        $request->validate([
            'USUARIO'  => 'required|string|max:255|unique:usuarios,USUARIO',
            'password' => 'required|string|min:6|confirmed',
            'NOMBRE'   => 'required|string|max:255',
            'EMAIL'    => 'required|email|unique:usuarios,EMAIL',
            'ID_ROL'   => 'required|exists:roles,ID_ROL',
        ],
        [
            'USUARIO.unique' => 'Este nombre de usuario ya está en uso.',
            'EMAIL.unique'   => 'Este correo electrónico ya está registrado.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        // Crear usuario
        $nuevo = Usuario::create([
            'USUARIO'  => $request->USUARIO,
            'password' => bcrypt($request->password),
            'NOMBRE'   => $request->NOMBRE,
            'EMAIL'    => $request->EMAIL,
            'ID_ROL'   => $request->ID_ROL,
        ]);

        // Registrar bitácora (CREAR)
        BitacoraMovimientoController::registrar(
            'usuarios',
            'CREAR',
            null,
            $nuevo
        );

        return redirect()
            ->route('usuarios.index')
            ->with('success','Usuario creado correctamente.');
    }


    /* ============================================================
       LISTAR USUARIOS
    ============================================================ */
    public function index()
    {
        $usuarios = Usuario::with('rol')->orderBy('NOMBRE')->paginate(10);
        $todos    = Usuario::with('rol')->orderBy('NOMBRE')->get();

        return view('usuarios.index', compact('usuarios','todos'));
    }


    /* ============================================================
       FORMULARIO DE EDICIÓN
    ============================================================ */
    public function edit(Usuario $usuario)
    {
        $roles = Rol::all();
        return view('usuarios.edit', compact('usuario','roles'));
    }


    /* ============================================================
       ACTUALIZAR USUARIO
    ============================================================ */
    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'USUARIO'  => 'required|string|max:100|unique:usuarios,USUARIO,' . $usuario->ID_USUARIO . ',ID_USUARIO',
            'password' => 'nullable|string|min:6|confirmed',
            'NOMBRE'   => 'required|string|max:150',
            'EMAIL'    => 'nullable|email|max:150|unique:usuarios,EMAIL,' . $usuario->ID_USUARIO . ',ID_USUARIO',
            'ID_ROL'   => 'required|exists:roles,ID_ROL',
        ],
        [
            'USUARIO.unique' => 'Este nombre de usuario ya está en uso.',
            'EMAIL.unique'   => 'Este correo electrónico ya está registrado.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        ]);

        // Datos antes del cambio
        $antes = $usuario->replicate();

        // Actualizaciones
        $usuario->USUARIO = $request->USUARIO;
        $usuario->NOMBRE  = $request->NOMBRE;
        $usuario->EMAIL   = $request->EMAIL ?? null;
        $usuario->ID_ROL  = $request->ID_ROL;

        if ($request->password) {
            $usuario->password = bcrypt($request->password);
        }

        $usuario->save();

        // Bitácora (EDITAR)
        BitacoraMovimientoController::registrar(
            'usuarios',
            'EDITAR',
            $antes,
            $usuario
        );

        return redirect()
            ->route('usuarios.index')
            ->with('success','Usuario actualizado correctamente.');
    }


    /* ============================================================
       ELIMINAR USUARIO
    ============================================================ */
    public function destroy(Usuario $usuario)
    {
        // Datos antes
        $antes = $usuario->replicate();

        // Eliminar
        $usuario->delete();

        // Bitácora (ELIMINAR)
        BitacoraMovimientoController::registrar(
            'usuarios',
            'ELIMINAR',
            $antes,
            null
        );

        return redirect()
            ->route('usuarios.index')
            ->with('success','Usuario eliminado correctamente.');
    }
}
