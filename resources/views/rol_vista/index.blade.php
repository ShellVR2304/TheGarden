@extends('layouts.app')
@section('titulo','Permisos por Rol')

@section('contenido')

<div class="card-translucent">
    <h2>Asignar Vistas a Roles</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('rol_vista.store') }}" class="mt-3">
        @csrf

        <label>Rol</label>
        <select name="rol_id" class="form-control" required>
            @foreach($roles as $r)
            <option value="{{ $r->ID_ROL }}">{{ $r->NOMBRE }}</option>
            @endforeach
        </select>

        <label class="mt-2">Vista</label>
        <select name="vista_id" class="form-control" required>
            @foreach($vistas as $v)
            <option value="{{ $v->ID_VISTA }}">{{ $v->NOMBRE }}</option>
            @endforeach
        </select>

        <button class="btn btn-primary mt-3">Agregar Permiso</button>
    </form>

    <h3 class="mt-4">Permisos Existentes</h3>

    <table class="table table-hover table-responsive">
        <thead>
            <tr>
                <th>ID</th>
                <th>Rol</th>
                <th>Vista</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            @foreach($permisos as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->rol->NOMBRE }}</td>
                <td>{{ $p->vista->NOMBRE }}</td>
                <td>
                    <form action="{{ route('rol_vista.destroy', $p->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection
