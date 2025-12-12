@extends('layouts.app')
@section('titulo','Mobiliario')

@section('contenido')

<div class="card-translucent">

    <h2>Mobiliario</h2>

    {{-- ============================================================
         BUSQUEDA + BOTÓN CREAR
    ============================================================ --}}
    <div class="search-actions">

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text"
                id="buscarTexto"
                class="search-input"
                placeholder="Buscar mobiliario...">
        </div>

        <a href="{{ route('mobiliario.create') }}" class="btn btn-primary">
            + Nuevo Mobiliario
        </a>
    </div>

    {{-- BOTÓN MOSTRAR TODO --}}
    <button id="mostrarTodo"
            class="btn btn-secondary"
            style="margin-bottom:15px; display:none;">
        <i class="fa-solid fa-list"></i>
        Mostrar todo
    </button>

    {{-- ============================================================
         TABLA → RESPONSIVE CARDS EN MÓVIL
    ============================================================ --}}
    <div class="table-responsive">
        <table class="table" aria-label="Tabla de mobiliario">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Opciones</th>
                </tr>
            </thead>

            <tbody id="tablaMobiliario">
                @foreach($mobiliario as $m)
                <tr>
                    <td data-label="ID">{{ $m->ID_MOBILIARIO }}</td>

                    <td data-label="Tipo">{{ $m->TIPO }}</td>

                    <td data-label="Cantidad">{{ $m->CANTIDAD }}</td>

                    <td data-label="Precio Unitario">
                        {{ $m->PRECIO_UNITARIO ? '₡'.number_format($m->PRECIO_UNITARIO,2) : '-' }}
                    </td>

                    <td data-label="Opciones">

                        {{-- Editar --}}
                        <a href="{{ route('mobiliario.edit', $m->ID_MOBILIARIO) }}"
                           class="btn-action-edit">
                           <i class="fas fa-pen"></i> Editar
                        </a>

                        {{-- Eliminar --}}
                        <form action="{{ route('mobiliario.destroy', $m->ID_MOBILIARIO) }}"
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirmarEliminacionMobiliario(event)">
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
    <div id="paginacionNormal">
        {{ $mobiliario->links() }}
    </div>

</div>

@endsection


{{-- ===============================================================
   SCRIPTS — BUSCADOR + RESTAURACIÓN + CONFIRMACIÓN
================================================================ --}}
@push('scripts')
<script>

let tablaOriginal = "";
let paginacionOriginal = "";

/* ================================================
   Guardar tabla y paginación original
================================================ */
document.addEventListener("DOMContentLoaded", function() {
    tablaOriginal = document.getElementById("tablaMobiliario").innerHTML;
    paginacionOriginal = document.getElementById("paginacionNormal").innerHTML;
});


/* ================================================
   BUSCADOR GLOBAL (sin recargar)
================================================ */
document.addEventListener("DOMContentLoaded", function () {

    const todas = @json($todos);
    const input = document.getElementById("buscarTexto");
    const tbody = document.getElementById("tablaMobiliario");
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

        todas.forEach(m => {

            const tipo = (m.TIPO ?? '').toLowerCase();
            const id = String(m.ID_MOBILIARIO).toLowerCase();
            const cantidad = String(m.CANTIDAD).toLowerCase();
            const precio = m.PRECIO_UNITARIO ? String(m.PRECIO_UNITARIO).toLowerCase() : "";

            const empieza = t => t.startsWith(filtro);

            if (empieza(tipo) || empieza(id) || empieza(cantidad) || empieza(precio)) {

                tbody.innerHTML += `
                    <tr>
                        <td data-label="ID">${m.ID_MOBILIARIO}</td>
                        <td data-label="Tipo">${m.TIPO}</td>
                        <td data-label="Cantidad">${m.CANTIDAD}</td>
                        <td data-label="Precio Unitario">${m.PRECIO_UNITARIO ? "₡" + parseFloat(m.PRECIO_UNITARIO).toFixed(2) : "-"}</td>

                        <td data-label="Opciones">

                            <a href="/mobiliario/${m.ID_MOBILIARIO}/edit"
                               class="btn-action-edit">
                                <i class="fas fa-pen"></i> Editar
                            </a>

                            <form action="/mobiliario/${m.ID_MOBILIARIO}" method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirmarEliminacionMobiliario(event)">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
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


/* ================================================
   RESTAURAR TABLA + PAGINACIÓN
================================================ */
function restaurarTabla() {
    const tbody = document.getElementById("tablaMobiliario");
    const pag = document.getElementById("paginacionNormal");
    const input = document.getElementById("buscarTexto");
    const btnMostrar = document.getElementById("mostrarTodo");

    tbody.innerHTML = tablaOriginal;
    pag.innerHTML = paginacionOriginal;

    pag.style.display = "block";
    btnMostrar.style.display = "none";
    input.value = "";
}


/* ================================================
   CONFIRMACIÓN ELIMINAR MOBILIARIO
================================================ */
function confirmarEliminacionMobiliario(e) {
    e.preventDefault();

    if (!confirm("¿Está seguro de eliminar este mobiliario?")) return false;

    if (!confirm("Confirmación final: Esta acción no se puede deshacer. ¿Eliminar definitivamente?"))
        return false;

    e.target.submit();
}

</script>
@endpush
