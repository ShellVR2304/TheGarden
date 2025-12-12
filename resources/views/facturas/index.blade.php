@extends('layouts.app')
@section('titulo','Facturas')

@section('contenido')

<div class="card-translucent">

    <h2>Facturas</h2>

    {{-- ============================================================
         BUSCADOR + CREAR
    ============================================================ --}}
    <div class="search-actions">

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text"
                id="buscarTexto"
                class="search-input"
                placeholder="Buscar factura...">
        </div>

        <a href="{{ route('facturas.create') }}" class="btn btn-primary">
            + Nueva Factura
        </a>
    </div>

    {{-- BOTÓN MOSTRAR TODO --}}
    <button id="mostrarTodo"
            class="btn btn-secondary"
            style="display:none; margin-bottom:15px;">
        <i class="fa-solid fa-list"></i> Mostrar todas las facturas
    </button>

    {{-- ============================================================
         TABLA → RESPONSIVE CARD EN MÓVIL
    ============================================================ --}}
    <div class="table-responsive">
        <table class="table tabla-facturas" aria-label="Tabla de facturas">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Reserva</th>
                    <th>Fecha Emisión</th>
                    <th>Monto Total</th>
                    <th>Método de Pago</th>
                    <th>Opciones</th>
                </tr>
            </thead>

            <tbody id="tablaFacturas">
                @foreach($facturas as $f)
                <tr class="fila-factura">

                    <td data-label="ID">{{ $f->ID_FACTURA }}</td>
                    <td data-label="Reserva">#{{ $f->ID_RESERVA }}</td>
                    <td data-label="Fecha">{{ $f->FECHA_EMISION }}</td>
                    <td data-label="Monto">₡{{ number_format($f->MONTO_TOTAL, 2) }}</td>
                    <td data-label="Método">{{ $f->METODO_PAGO }}</td>

                    <td data-label="Opciones" style="white-space:nowrap;">

                        {{-- Botón EDITAR --}}
                        <a href="{{ route('facturas.edit', $f->ID_FACTURA) }}" 
                           class="btn-action-edit">
                           <i class="fas fa-pen"></i> Editar
                        </a>

                        {{-- Botón ELIMINAR --}}
                        <form action="{{ route('facturas.destroy', $f->ID_FACTURA) }}"
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirmarEliminacionFactura(event)">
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

    {{-- PAGINACIÓN NORMAL --}}
    <div id="paginacionNormal">
        {{ $facturas->links() }}
    </div>

</div>

@endsection



{{-- ===============================================================
   SCRIPTS – BUSCADOR + ELIMINACIÓN
================================================================ --}}
@push('scripts')
<script>

let tablaOriginal = "";
let paginacionOriginal = "";

/* Guardar tabla y paginación original */
document.addEventListener("DOMContentLoaded", () => {
    tablaOriginal = document.getElementById("tablaFacturas").innerHTML;
    paginacionOriginal = document.getElementById("paginacionNormal").innerHTML;
});


/* =============================
      BUSCADOR dinámico
============================= */
document.addEventListener("DOMContentLoaded", function () {

    const todas = @json($todos);

    const input = document.getElementById("buscarTexto");
    const tbody = document.getElementById("tablaFacturas");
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

        todas.forEach(f => {

            const id = String(f.ID_FACTURA).toLowerCase();
            const reserva = String(f.ID_RESERVA).toLowerCase();
            const fecha = String(f.FECHA_EMISION).toLowerCase();
            const metodo = (f.METODO_PAGO ?? '').toLowerCase();

            const empieza = t => t.startsWith(filtro);

            if (empieza(id) || empieza(reserva) || empieza(fecha) || empieza(metodo)) {

                tbody.innerHTML += `
                    <tr>
                        <td data-label="ID">${f.ID_FACTURA}</td>
                        <td data-label="Reserva">#${f.ID_RESERVA}</td>
                        <td data-label="Fecha">${f.FECHA_EMISION}</td>
                        <td data-label="Monto">₡${parseFloat(f.MONTO_TOTAL).toFixed(2)}</td>
                        <td data-label="Método">${f.METODO_PAGO}</td>

                        <td data-label="Opciones" style="white-space:nowrap;">

                            <a href="/facturas/${f.ID_FACTURA}/edit" class="btn-action-edit">
                                <i class="fas fa-pen"></i> Editar
                            </a>

                            <form action="/facturas/${f.ID_FACTURA}" method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirmarEliminacionFactura(event)">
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


/* =============================
      RESTAURAR TABLA
============================= */
function restaurarTabla() {
    const tbody = document.getElementById("tablaFacturas");
    const pag = document.getElementById("paginacionNormal");
    const btnMostrar = document.getElementById("mostrarTodo");
    const input = document.getElementById("buscarTexto");

    tbody.innerHTML = tablaOriginal;
    pag.innerHTML = paginacionOriginal;

    pag.style.display = "block";
    btnMostrar.style.display = "none";
    input.value = "";
}


/* =============================
      CONFIRMAR ELIMINACIÓN
============================= */
function confirmarEliminacionFactura(e) {
    e.preventDefault();

    if (!confirm("¿Está seguro de eliminar esta factura?")) return false;

    if (!confirm("Confirmación final: Esta acción no se puede deshacer. ¿Eliminar permanentemente?")) 
        return false;

    e.target.submit();
}

</script>
@endpush
