@extends('layouts.app')
@section('titulo','Clientes')

@section('contenido')

<div class="card-translucent">

    <h2>Clientes</h2>

    {{-- ============================================================
         BUSCADOR + NUEVO CLIENTE
    ============================================================ --}}
    <div class="search-actions">

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>

            <input type="text"
                   id="buscarCliente"
                   class="search-input"
                   placeholder="Buscar cliente...">
        </div>

        <a href="{{ route('clientes.create') }}" class="btn btn-primary">
            + Nuevo Cliente
        </a>
    </div>

    {{-- BOTÓN MOSTRAR TODOS --}}
    <button id="mostrarTodoClientes"
            class="btn btn-secondary"
            style="margin-bottom:15px; display:none;">
        <i class="fa-solid fa-list"></i> Mostrar todos
    </button>

    {{-- ============================================================
         TABLA RESPONSIVA → CARDS EN MÓVIL
    ============================================================ --}}
    <div class="table-responsive">
        <table class="table tabla-clientes">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Opciones</th>
                </tr>
            </thead>

            <tbody id="tablaClientes">
                @foreach($clientes as $c)
                <tr class="fila-cliente">
                    <td data-label="ID">{{ $c->ID_CLIENTE }}</td>
                    <td data-label="Nombre">{{ $c->NOMBRE }}</td>
                    <td data-label="Teléfono">{{ $c->TELEFONO ?? '-' }}</td>
                    <td data-label="Correo">{{ $c->CORREO ?? '-' }}</td>
                    <td data-label="Dirección">{{ $c->DIRECCION ?? '-' }}</td>

                    <td data-label="Opciones">

                        {{-- Botón Editar --}}
                        <a href="{{ route('clientes.edit', $c->ID_CLIENTE) }}"
                           class="btn-action-edit">
                            <i class="fas fa-pen"></i> Editar
                        </a>

                        {{-- Botón Eliminar (formato oficial .btn-delete) --}}
                        <form action="{{ route('clientes.destroy', $c->ID_CLIENTE) }}"
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirmarEliminacionCliente(event)">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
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
    <div id="paginacionClientes">
        {{ $clientes->links() }}
    </div>

</div>

@endsection


@push('scripts')
<script>

let tablaOriginalClientes = "";
let paginacionOriginalClientes = "";


/* Guardar tabla original y paginación */
document.addEventListener("DOMContentLoaded", function () {
    tablaOriginalClientes = document.getElementById("tablaClientes").innerHTML;
    paginacionOriginalClientes = document.getElementById("paginacionClientes").innerHTML;
});


/* ============================================================
   Buscador dinámico sin recargar
============================================================ */
document.addEventListener("DOMContentLoaded", function () {

    const todos = @json($todos);
    const input = document.getElementById("buscarCliente");
    const tbody = document.getElementById("tablaClientes");
    const pag = document.getElementById("paginacionClientes");
    const btnMostrar = document.getElementById("mostrarTodoClientes");

    input.addEventListener("input", function () {

        const filtro = input.value.trim().toLowerCase();

        if (filtro === "") {
            restaurarTablaClientes();
            return;
        }

        pag.style.display = "none";
        btnMostrar.style.display = "inline-block";
        tbody.innerHTML = "";

        todos.forEach(c => {

            const nombre = (c.NOMBRE ?? "").toLowerCase();
            const tel = (c.TELEFONO ?? "").toLowerCase();
            const correo = (c.CORREO ?? "").toLowerCase();
            const id = String(c.ID_CLIENTE).toLowerCase();

            const empieza = t => t.startsWith(filtro);

            if (empieza(nombre) || empieza(tel) || empieza(correo) || empieza(id)) {

                tbody.innerHTML += `
                    <tr class="fila-cliente">

                        <td data-label="ID">${c.ID_CLIENTE}</td>
                        <td data-label="Nombre">${c.NOMBRE}</td>
                        <td data-label="Teléfono">${c.TELEFONO ?? "-"}</td>
                        <td data-label="Correo">${c.CORREO ?? "-"}</td>
                        <td data-label="Dirección">${c.DIRECCION ?? "-"}</td>

                        <td data-label="Opciones">

                            <a href="/clientes/${c.ID_CLIENTE}/edit" class="btn-action-edit">
                                <i class="fas fa-pen"></i> Editar
                            </a>

                            <form action="/clientes/${c.ID_CLIENTE}" 
                                  method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirmarEliminacionCliente(event)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>

                        </td>

                    </tr>`;
            }

        });

    });

});


/* ============================================================
   Restaurar tabla
============================================================ */
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("mostrarTodoClientes")
        .addEventListener("click", function () {
            restaurarTablaClientes();
        });
});

function restaurarTablaClientes() {
    document.getElementById("tablaClientes").innerHTML = tablaOriginalClientes;
    document.getElementById("paginacionClientes").innerHTML = paginacionOriginalClientes;

    document.getElementById("buscarCliente").value = "";
    document.getElementById("mostrarTodoClientes").style.display = "none";
}


/* ============================================================
   Confirmación antes de eliminar
============================================================ */
function confirmarEliminacionCliente(e) {
    e.preventDefault();

    if (!confirm("¿Está seguro de eliminar este cliente?")) return false;

    if (!confirm("Confirmación final: Esta acción no se puede deshacer. ¿Eliminar definitivamente?"))
        return false;

    e.target.submit();
}

</script>
@endpush
