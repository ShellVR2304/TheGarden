@extends('layouts.app')
@section('titulo','Roles')

@section('contenido')

<div class="card-translucent">

    <h2>Listado de Roles</h2>

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- BUSQUEDA + BOTÓN CREAR --}}
    <div class="search-actions">

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text"
                id="buscarTexto"
                class="search-input"
                placeholder="Buscar rol...">
        </div>

        <a href="{{ route('roles.create') }}" class="btn btn-primary">
            + Crear Rol
        </a>
    </div>

    {{-- BOTÓN MOSTRAR TODO --}}
    <button id="mostrarTodo"
        class="btn btn-secondary"
        style="margin-bottom:15px; display:none;">
        <i class="fa-solid fa-list"></i>
        Mostrar todos los roles
    </button>

    {{-- TABLA --}}
    <div class="table-responsive">
        <table class="table table-hover tabla-roles">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del Rol</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody id="tablaRoles">
                @foreach($roles as $rol)
                <tr class="fila-rol">

                    <td data-label="ID">{{ $rol->ID_ROL }}</td>
                    <td data-label="Nombre">{{ $rol->NOMBRE }}</td>
                    <td data-label="Descripción">{{ $rol->DESCRIPCION }}</td>

                    <td data-label="Acciones" style="white-space: nowrap;">
                        <a href="{{ route('roles.edit', $rol->ID_ROL) }}"
                           class="btn-action-edit">
                            <i class="fas fa-pen"></i> Editar
                        </a>

                        <form action="{{ route('roles.destroy', $rol->ID_ROL) }}"
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirm('¿Deseas eliminar este rol?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn-action-edit"
                                    style="background:#ff4f4f;">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>

                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    {{-- PAGINACIÓN ORIGINAL --}}
    <div id="paginacionNormal">
        {{ $roles->links() }}
    </div>

</div>

@endsection


{{-- ================================================================
   SCRIPTS — Buscador, Restauración
================================================================ --}}
@push('scripts')

<script>

let tablaOriginal = "";
let paginacionOriginal = "";

/* Guardar tabla y pag original */
document.addEventListener("DOMContentLoaded", function() {
    tablaOriginal = document.getElementById("tablaRoles").innerHTML;
    paginacionOriginal = document.getElementById("paginacionNormal").innerHTML;
});


/* BUSCADOR GLOBAL */
document.addEventListener("DOMContentLoaded", function () {

    const todas = @json($todos);
    const input = document.getElementById("buscarTexto");
    const tbody = document.getElementById("tablaRoles");
    const pag = document.getElementById("paginacionNormal");
    const btnMostrar = document.getElementById("mostrarTodo");

    input.addEventListener("input", function () {

        const filtro = input.value.trim().toLowerCase();

        if (filtro === "") {
            restaurarTabla();
            return;
        }

        pag.style.display = "none";
        btnMostrar.style.display = "inline-block";
        tbody.innerHTML = "";

        todas.forEach(r => {

            const nombre      = (r.NOMBRE ?? '').toLowerCase();
            const descripcion = (r.DESCRIPCION ?? '').toLowerCase();
            const id          = String(r.ID_ROL).toLowerCase();

            const empieza = t => t.startsWith(filtro);

            if (empieza(nombre) || empieza(descripcion) || empieza(id)) {

                tbody.innerHTML += `
                    <tr>
                        <td data-label="ID">${r.ID_ROL}</td>
                        <td data-label="Nombre">${r.NOMBRE}</td>
                        <td data-label="Descripción">${r.DESCRIPCION ?? '-'}</td>

                        <td data-label="Acciones" style="white-space:nowrap;">
                            <a href="/roles/${r.ID_ROL}/edit" class="btn-action-edit">
                                <i class="fas fa-pen"></i> Editar
                            </a>

                            <form action="/roles/${r.ID_ROL}" method="POST" style="display:inline;">
                                @csrf
                                @method("DELETE")
                                <button class="btn-action-edit" style="background:#ff4f4f;">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                `;
            }
        });

    });

});


/* BOTÓN MOSTRAR TODO */
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("mostrarTodo").addEventListener("click", function () {
        restaurarTabla();
    });
});


/* RESTAURAR TABLA */
function restaurarTabla() {

    const tbody = document.getElementById("tablaRoles");
    const pag   = document.getElementById("paginacionNormal");
    const btn   = document.getElementById("mostrarTodo");
    const input = document.getElementById("buscarTexto");

    tbody.innerHTML = tablaOriginal;
    pag.innerHTML   = paginacionOriginal;

    pag.style.display = "block";
    btn.style.display = "none";
    input.value = "";
}

</script>

@endpush
