<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\MobiliarioController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\BitacoraMovimientoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BitacoraSesionController;
use App\Http\Controllers\ReporteController;

/*-------------------- RUTAS PÚBLICAS (LOGIN) --------------------*/

Route::get('/login', [AuthController::class, 'vistaLogin'])->name('login');
Route::post('/login', [AuthController::class, 'iniciarSesion'])->name('login.procesar');
Route::get('/logout', [AuthController::class, 'cerrarSesion'])->name('logout');

Route::get('/', function () {
    return redirect()->route('login');
});

/*-------------------- RUTAS PROTEGIDAS POR LOGIN --------------------*/
Route::middleware(['auth'])->group(function () {

    Route::get('/inicio', function () {
        return view('inicio');
    })->name('inicio');


    /*-------------------- ROLES --------------------*/
    Route::resource('roles', RolController::class)
        ->middleware('checkVista:roles');


    /*-------------------- USUARIOS --------------------*/

    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->middleware('checkVista:usuarios')
        ->name('usuarios.index');

    Route::get('/usuarios/create', [UsuarioController::class, 'create'])
        ->middleware('checkVista:usuarios')
        ->name('usuarios.create');

    Route::post('/usuarios', [UsuarioController::class, 'store'])
        ->middleware('checkVista:usuarios')
        ->name('usuarios.store');

    Route::get('/usuarios/{usuario}/edit', [UsuarioController::class, 'edit'])
        ->middleware('checkVista:usuarios')
        ->name('usuarios.edit');

    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])
        ->middleware('checkVista:usuarios')
        ->name('usuarios.update');

    Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])
        ->middleware('checkVista:usuarios')
        ->name('usuarios.destroy');


    /*-------------------- CLIENTES --------------------*/

    Route::get('/clientes', [ClienteController::class, 'index'])
        ->middleware('checkVista:clientes')
        ->name('clientes.index');

    Route::get('/clientes/create', [ClienteController::class, 'create'])
        ->middleware('checkVista:clientes')
        ->name('clientes.create');

    Route::post('/clientes', [ClienteController::class, 'store'])
        ->middleware('checkVista:clientes')
        ->name('clientes.store');

    Route::get('/clientes/{cliente}/edit', [ClienteController::class, 'edit'])
        ->middleware('checkVista:clientes')
        ->name('clientes.edit');

    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])
        ->middleware('checkVista:clientes')
        ->name('clientes.update');

    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])
        ->middleware('checkVista:clientes')
        ->name('clientes.destroy');

    // 🔍 BUSCADOR DE CLIENTES (AUTOCOMPLETE PARA RESERVAS)
    Route::get('/clientes/buscar', [ClienteController::class, 'buscar'])
        ->name('clientes.buscar');


    /*-------------------- RESERVAS --------------------*/

    Route::get('/reservas', [ReservaController::class, 'index'])
        ->middleware('checkVista:reservas')
        ->name('reservas.index');

    Route::get('/reservas/create', [ReservaController::class, 'create'])
        ->middleware('checkVista:reservas')
        ->name('reservas.create');

    Route::post('/reservas', [ReservaController::class, 'store'])
        ->middleware('checkVista:reservas')
        ->name('reservas.store');

    Route::get('/reservas/{reserva}/edit', [ReservaController::class, 'edit'])
        ->middleware('checkVista:reservas')
        ->name('reservas.edit');

    Route::put('/reservas/{reserva}', [ReservaController::class, 'update'])
        ->middleware('checkVista:reservas')
        ->name('reservas.update');

    Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])
        ->middleware('checkVista:reservas')
        ->name('reservas.destroy');


    /*-------------------- MOBILIARIO --------------------*/

    Route::get('/mobiliario', [MobiliarioController::class, 'index'])
        ->middleware('checkVista:mobiliario')
        ->name('mobiliario.index');

    Route::get('/mobiliario/create', [MobiliarioController::class, 'create'])
        ->middleware('checkVista:mobiliario')
        ->name('mobiliario.create');

    Route::post('/mobiliario', [MobiliarioController::class, 'store'])
        ->middleware('checkVista:mobiliario')
        ->name('mobiliario.store');

    Route::get('/mobiliario/{mobiliario}/edit', [MobiliarioController::class, 'edit'])
        ->middleware('checkVista:mobiliario')
        ->name('mobiliario.edit');

    Route::put('/mobiliario/{mobiliario}', [MobiliarioController::class, 'update'])
        ->middleware('checkVista:mobiliario')
        ->name('mobiliario.update');

    Route::delete('/mobiliario/{mobiliario}', [MobiliarioController::class, 'destroy'])
        ->middleware('checkVista:mobiliario')
        ->name('mobiliario.destroy');


    /*-------------------- FACTURAS --------------------*/

    Route::get('/facturas', [FacturaController::class, 'index'])
        ->middleware('checkVista:facturas')
        ->name('facturas.index');

    Route::get('/facturas/create', [FacturaController::class, 'create'])
        ->middleware('checkVista:facturas')
        ->name('facturas.create');

    Route::post('/facturas', [FacturaController::class, 'store'])
        ->middleware('checkVista:facturas')
        ->name('facturas.store');

    Route::get('/facturas/{factura}/edit', [FacturaController::class, 'edit'])
        ->middleware('checkVista:facturas')
        ->name('facturas.edit');

    Route::put('/facturas/{factura}', [FacturaController::class, 'update'])
        ->middleware('checkVista:facturas')
        ->name('facturas.update');

    Route::delete('/facturas/{factura}', [FacturaController::class, 'destroy'])
        ->middleware('checkVista:facturas')
        ->name('facturas.destroy');


    /*-------------------- BITÁCORA DE SESIONES --------------------*/

    Route::get('/bitacora-sesiones', [BitacoraSesionController::class, 'index'])
        ->middleware('checkVista:bitacora_sesiones')
        ->name('bitacora_sesiones.index');

    Route::get('/bitacora-sesiones/excel', [BitacoraSesionController::class, 'exportarExcel'])
        ->middleware('checkVista:bitacora_sesiones')
        ->name('bitacora_sesiones.excel');

    Route::delete('/bitacora-sesiones/limpiar', [BitacoraSesionController::class, 'limpiar'])
        ->middleware('checkVista:bitacora_sesiones')
        ->name('bitacora_sesiones.limpiar');


    /*-------------------- BITÁCORA DE MOVIMIENTOS --------------------*/

    Route::get('/bitacora-movimientos', [BitacoraMovimientoController::class, 'index'])
        ->middleware('checkVista:bitacora_movimientos')
        ->name('bitacora_movimientos.index');

    Route::get('/bitacora-movimientos/excel', [BitacoraMovimientoController::class, 'exportarExcel'])
        ->middleware('checkVista:bitacora_movimientos')
        ->name('bitacora_movimientos.excel');

    /*-------------------- AYUDA --------------------*/

    Route::view('/ayuda', 'ayuda.index')
        ->middleware('checkVista:ayuda')
        ->name('ayuda.index');
        
        /*-------------------- REPORTES --------------------*/



/* Vista del menú de Reportes */
Route::get('/reportes', [ReporteController::class, 'index'])
    ->middleware('checkVista:reportes')
    ->name('reportes.index');

/* Reporte de Reservas */
Route::get('/reportes/reservas', [ReporteController::class, 'reporteReservas'])
    ->middleware('checkVista:reportes')
    ->name('reportes.reservas');

/* Reporte de Mobiliario */
Route::get('/reportes/mobiliario', [ReporteController::class, 'reporteMobiliario'])
    ->middleware('checkVista:reportes')
    ->name('reportes.mobiliario');

/* Reporte de Facturas (YA NO ingresos) */
Route::get('/reportes/facturas', [ReporteController::class, 'reporteFacturas'])
    ->middleware('checkVista:reportes')
    ->name('reportes.facturas');

});
