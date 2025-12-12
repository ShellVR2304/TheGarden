<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BitacoraSesion;
use Carbon\Carbon;

class AuthController extends Controller
{
    // Mostrar vista login
    public function vistaLogin()
    {
        return view('auth.login');
    }

    // Procesar login
    public function iniciarSesion(Request $request)
    {
        // Validaciones simples
        $request->validate([
            'usuario' => 'required',
            'contraseña' => 'required'
        ]);

        // Credenciales según tu base de datos
        $credenciales = [
            'USUARIO' => $request->usuario,
            'password' => $request->contraseña
        ];

        // Intentar login
        if (Auth::attempt($credenciales)) {

            $usuario = Auth::user();


            // BUSCAR SI YA EXISTE UNA SESIÓN ABIERTA
            $sesionAbierta = BitacoraSesion::where('ID_USUARIO', $usuario->ID_USUARIO)
                ->whereNull('HORA_SALIDA')
                ->first();

            // Si NO hay una sesión abierta, crear una nueva
            if (!$sesionAbierta) {

                BitacoraSesion::create([
                    'ID_USUARIO'     => $usuario->ID_USUARIO,
                    'NOMBRE_USUARIO' => $usuario->NOMBRE,
                    'HORA_INGRESO'   => Carbon::now(),
                    'HORA_SALIDA'    => null
                ]);
            }

            return redirect()->route('inicio');
        }

        return back()->withErrors(['mensaje' => 'Credenciales incorrectas']);
    }

    // Cerrar sesión
    public function cerrarSesion(Request $request)
    {
        $usuario = Auth::user();

        if ($usuario) {

            // BUSCAR LA ÚLTIMA SESIÓN ABIERTA
            $sesion = BitacoraSesion::where('ID_USUARIO', $usuario->ID_USUARIO)
                ->whereNull('HORA_SALIDA')
                ->latest('HORA_INGRESO')
                ->first();

            // Si existe, actualizar su hora de salida
            if ($sesion) {
                $sesion->update([
                    'HORA_SALIDA' => Carbon::now()
                ]);
            }

            // Procesar el logout
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login');
    }
}
