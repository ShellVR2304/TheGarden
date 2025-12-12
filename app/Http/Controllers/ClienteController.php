<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Http\Controllers\BitacoraMovimientoController;

class ClienteController extends Controller
{
    // ============================================================
    // LISTA DE CLIENTES (PAGINADOS)
    // ============================================================
    public function index(Request $request)
    {
        // Lista principal paginada
        $clientes = Cliente::orderBy('NOMBRE')->paginate(10);

        // Lista completa (para buscadores)
        $todos = Cliente::orderBy('NOMBRE')->get();

        return view('clientes.index', compact('clientes', 'todos'));
    }

    // ============================================================
    // FORMULARIO CREAR
    // ============================================================
    public function create()
    {
        return view('clientes.create');
    }

    // ============================================================
    // GUARDAR CLIENTE NUEVO
    // ============================================================
    public function store(Request $request)
    {
        // Validación de campos + duplicados
        $request->validate([
            'NOMBRE'    => 'required|string|max:150',
            'TELEFONO'  => 'nullable|string|max:50|unique:clientes,TELEFONO',
            'CORREO'    => 'nullable|string|max:150|unique:clientes,CORREO',
            'DIRECCION' => 'nullable|string|max:255',
        ],
        [
            'TELEFONO.unique' => 'El teléfono ya está registrado.',
            'CORREO.unique'   => 'El correo ya está registrado.',
        ]);

        // Crear cliente
        $nuevoCliente = Cliente::create($request->all());

        // Registrar en bitácora
        BitacoraMovimientoController::registrar(
            'clientes',
            'CREAR',
            null,
            $nuevoCliente
        );

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    // ============================================================
    // FORMULARIO EDITAR
    // ============================================================
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    // ============================================================
    // ACTUALIZAR CLIENTE
    // ============================================================
    public function update(Request $request, Cliente $cliente)
    {
        // Validación con "ignore ID" para evitar falsos duplicados
        $request->validate([
            'NOMBRE'    => 'required|string|max:150',
            'TELEFONO'  => 'nullable|string|max:50|unique:clientes,TELEFONO,' . $cliente->ID_CLIENTE . ',ID_CLIENTE',
            'CORREO'    => 'nullable|string|max:150|unique:clientes,CORREO,' . $cliente->ID_CLIENTE . ',ID_CLIENTE',
            'DIRECCION' => 'nullable|string|max:255',
        ],
        [
            'TELEFONO.unique' => 'El teléfono ya está registrado.',
            'CORREO.unique'   => 'El correo ya está registrado.',
        ]);

        // Guardar datos antes del cambio (para la bitácora)
        $antes = $cliente->replicate();

        // Actualizar cliente
        $cliente->update($request->all());

        // Registrar en bitácora
        BitacoraMovimientoController::registrar(
            'clientes',
            'EDITAR',
            $antes,
            $cliente
        );

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    // ============================================================
    // ELIMINAR CLIENTE
    // ============================================================
    public function destroy(Cliente $cliente)
    {
        // Datos previos
        $antes = $cliente->replicate();

        // Eliminar
        $cliente->delete();

        // Bitácora
        BitacoraMovimientoController::registrar(
            'clientes',
            'ELIMINAR',
            $antes,
            null
        );

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }

    // ============================================================
    // AUTOCOMPLETE PARA RESERVAS
    // ============================================================
    public function buscar(Request $request)
    {
        $term = $request->get('term');

        $clientes = Cliente::where('NOMBRE', 'LIKE', '%' . $term . '%')
            ->orderBy('NOMBRE')
            ->limit(10)
            ->get([
                'ID_CLIENTE',
                'NOMBRE',
                'TELEFONO'
            ]);

        return response()->json($clientes);
    }
}
