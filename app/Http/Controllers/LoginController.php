<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\BitacoraSesion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class LoginController extends Controller
{
   
    public function showLoginForm()
    {
        return view('auth.login');
    }

    //  Validar inicio de sesión
    public function login(Request $request)
    {
        $request->validate([
            'USUARIO' => 'required',
            'password' => 'required'
        ]);

        // Buscar el usuario
        $usuario = Usuario::where('USUARIO', $request->USUARIO)->first();

        // Validar credenciales
        if (!$usuario || !Hash::check($request->password, $usuario->CONTRASEÑA)) {
            return back()->withErrors(['error' => 'Usuario o contraseña incorrectos.']);
        }

        // Iniciar sesión
        Auth::login($usuario);

        BitacoraSesion::create([
            'ID_USUARIO'     => $usuario->ID_USUARIO,
            'NOMBRE_USUARIO' => $usuario->NOMBRE,   
            'HORA_INGRESO'   => Carbon::now(),      
            'HORA_SALIDA'    => null                
        ]);

        return redirect()->route('inicio');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        $usuario = Auth::user();

        if ($usuario) {

            // Buscar la sesión abierta más reciente
            $sesion = BitacoraSesion::where('ID_USUARIO', $usuario->ID_USUARIO)
                ->whereNull('HORA_SALIDA')
                ->latest('HORA_INGRESO')
                ->first();

            // Registrar salida
            if ($sesion) {
                $sesion->update([
                    'HORA_SALIDA' => Carbon::now()
                ]);
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login');
    }
}
