@extends('layouts.app')
@section('titulo','Usuarios')

@section('contenido')

<div class="card-translucent">

    <h2>Gestión de Usuarios</h2>

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div style="color:#8dff8d; font-weight:bold; margin-bottom:1rem;">
            {{ session('success') }}
        </div>
    @endif

    {{-- BUSCADOR + NUEVO --}}
    <div class="search-actions">

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input 
                type="text"
                id="buscarTexto"
                class="search-input"
                placeholder="Buscar usuario...">
        </div>

        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
            + Nuevo Usuario
        </a>
    </div>

    {{-- MOSTRAR TODO --}}
    <button id="mostrarTodo"
            class="btn btn-secondary"
            style="margin-bottom:15px; display:none;">
        <i class="fa-solid fa-list"></i> Mostrar todo
    </button>

    {{-- TABLA --}}
    <div class="table-responsive">
        <table class="table" aria-label="Tabla de usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody id="tablaUsuarios">
                @foreach($usuarios as $u)
                <tr>

                    <td data-label="ID">{{ $u->ID_USUARIO }}</td>
                    <td data-label="Usuario">{{ $u->USUARIO }}</td>
                    <td data-label="Nombre">{{ $u->NOMBRE }}</td>
                    <td data-label="Email">{{ $u->EMAIL }}</td>
                    <td data-label="Rol">{{ $u->rol->NOMBRE ?? 'N/A' }}</td>

                    <td data-label="Acciones" style="white-space:nowrap;">

                        <a href="{{ route('usuarios.edit',$u->ID_USUARIO) }}" 
                           class="btn-action-edit" title="Editar">
                            <i class="fas fa-pen"></i> Editar
                        </a>

                        <form action="{{ route('usuarios.destroy',$u->ID_USUARIO) }}" 
                              method="POST"
                              onsubmit="return confirm('¿Eliminar usuario?');"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button class="btn-action-edit"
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

    {{-- PAGINACIÓN --}}
    <div id="paginacionNormal">
        {{ $usuarios->links() }}
    </div>

</div>

@endsection



{{-- ===============================================================
     SCRIPTS — Buscador dinámico + Restauración
================================================================ --}}
@push('scripts')
<script>

let tablaOriginal = "";
let paginacionOriginal = "";

/* Guardar tabla y paginación original */
document.addEventListener("DOMContentLoaded", function() {
    tablaOriginal = document.getElementById("tablaUsuarios").innerHTML;
    paginacionOriginal = document.getElementById("paginacionNormal").innerHTML;
});


/* BUSCADOR DINÁMICO */
document.addEventListener("DOMContentLoaded", function () {

    const todas = @json($todos);
    const input   = document.getElementById("buscarTexto");
    const tbody   = document.getElementById("tablaUsuarios");
    const pag     = document.getElementById("paginacionNormal");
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

        todas.forEach(u => {

            const usuario = (u.USUARIO ?? '').toLowerCase();
            const nombre  = (u.NOMBRE ?? '').toLowerCase();
            const email   = (u.EMAIL ?? '').toLowerCase();
            const rol     = (u.rol?.NOMBRE ?? '').toLowerCase();
            const id      = String(u.ID_USUARIO).toLowerCase();

            const empieza = t => t.startsWith(filtro);

            if (empieza(usuario) || empieza(nombre) || empieza(email) || empieza(rol) || empieza(id)) {

                tbody.innerHTML += `
                    <tr>
                        <td data-label="ID">${u.ID_USUARIO}</td>
                        <td data-label="Usuario">${u.USUARIO}</td>
                        <td data-label="Nombre">${u.NOMBRE}</td>
                        <td data-label="Email">${u.EMAIL}</td>
                        <td data-label="Rol">${u.rol?.NOMBRE ?? "N/A"}</td>

                        <td data-label="Acciones">
                            <a href="/usuarios/${u.ID_USUARIO}/edit" class="btn-action-edit">
                               <i class="fas fa-pen"></i> Editar
                            </a>

                            <form action="/usuarios/${u.ID_USUARIO}" method="POST" style="display:inline;">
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


/* BOTÓN RESTAURAR */
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("mostrarTodo").addEventListener("click", function () {
        restaurarTabla();
    });
});


/* FUNCIÓN RESTAURAR */
function restaurarTabla() {

    const tbody = document.getElementById("tablaUsuarios");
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
