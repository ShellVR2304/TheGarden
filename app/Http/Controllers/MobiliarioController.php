<?php

namespace App\Http\Controllers;

use App\Models\Mobiliario;
use Illuminate\Http\Request;
use App\Http\Controllers\BitacoraMovimientoController;

class MobiliarioController extends Controller
{
    public function index(Request $request)
    {
        $mobiliario = Mobiliario::orderBy('TIPO')->paginate(10);
        $todos = Mobiliario::orderBy('TIPO')->get();

        return view('mobiliario.index', compact('mobiliario', 'todos'));
    }

    public function create()
    {
        return view('mobiliario.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'TIPO'            => 'required|string|max:100|unique:mobiliario,TIPO',
            'CANTIDAD'        => 'required|integer|min:0|max:9999',
            'PRECIO_UNITARIO' => 'nullable|numeric|min:0|max:999999.99'
        ],
        [
            'TIPO.unique' => 'Este tipo de mobiliario ya está registrado.'
        ]);

        $nuevo = Mobiliario::create($request->all());

        BitacoraMovimientoController::registrar(
            'mobiliario',
            'CREAR',
            null,
            $nuevo
        );

        return redirect()
            ->route('mobiliario.index')
            ->with('success', 'Mobiliario registrado correctamente.');
    }

    public function edit(Mobiliario $mobiliario)
    {
        return view('mobiliario.edit', compact('mobiliario'));
    }

    public function update(Request $request, Mobiliario $mobiliario)
    {
        $request->validate([
            'TIPO'            => 'required|string|max:100|unique:mobiliario,TIPO,' . $mobiliario->ID_MOBILIARIO . ',ID_MOBILIARIO',
            'CANTIDAD'        => 'required|integer|min:0|max:9999',
            'PRECIO_UNITARIO' => 'nullable|numeric|min:0|max:999999.99'
        ],
        [
            'TIPO.unique' => 'Ya existe otro mobiliario con este tipo.'
        ]);

        $antes = $mobiliario->replicate();

        $mobiliario->update($request->all());

        BitacoraMovimientoController::registrar(
            'mobiliario',
            'EDITAR',
            $antes,
            $mobiliario
        );

        return redirect()
            ->route('mobiliario.index')
            ->with('success', 'Mobiliario actualizado correctamente.');
    }

    public function destroy(Mobiliario $mobiliario)
    {
        $antes = $mobiliario->replicate();

        $mobiliario->delete();

        BitacoraMovimientoController::registrar(
            'mobiliario',
            'ELIMINAR',
            $antes,
            null
        );

        return redirect()
            ->route('mobiliario.index')
            ->with('success', 'Mobiliario eliminado correctamente.');
    }
}
