@extends('layouts.app')
@section('titulo','Crear Factura')

@section('contenido')

<div class="card-translucent card-form">

    <!-- Botón volver -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('facturas.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Crear Factura</h2>

    <form action="{{ route('facturas.store') }}" method="POST" id="formFactura">
        @csrf


        {{-- ================================================================
           BUSCADOR DE RESERVA (AUTOCOMPLETE)
        ================================================================= --}}
        <h3 class="section-title">Seleccionar Reserva</h3>

        <div class="search-wrapper" style="margin-bottom:10px;">
            <i class="fa fa-search search-icon"></i>
            <input type="text"
                   id="searchReserva"
                   class="search-input"
                   placeholder="Buscar reserva por nombre, fecha o tipo...">
        </div>

        <div id="reservaList" class="reserva-list">
            @foreach($reservas as $r)
            <div class="reserva-card"
                 data-id="{{ $r->ID_RESERVA }}"
                 data-nombre="{{ strtolower($r->cliente->NOMBRE ?? '') }}"
                 data-fecha="{{ strtolower($r->FECHA_EVENTO) }}"
                 data-tipo="{{ strtolower($r->TIPO_EVENTO) }}">

                <div class="reserva-title">
                    {{ $r->cliente->NOMBRE ?? 'Sin cliente' }}
                </div>
                <div class="reserva-sub">
                    {{ $r->TIPO_EVENTO }} — {{ $r->FECHA_EVENTO }}
                </div>
            </div>
            @endforeach
        </div>

        <!-- hidden input real -->
        <input type="hidden" name="ID_RESERVA" id="ID_RESERVA">
        <small class="error-text" id="err_reserva"></small>



        {{-- ================================================================
           FECHA DE EMISIÓN
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Fecha de Emisión</h3>

        <label>Fecha</label>
        <input type="date"
               name="FECHA_EMISION"
               id="FECHA_EMISION"
               class="form-control"
               required>
        <small class="error-text" id="err_fecha"></small>



        {{-- ================================================================
           MONTO TOTAL
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Monto Total</h3>

        <input type="number"
               step="0.01"
               min="0"
               name="MONTO_TOTAL"
               id="MONTO_TOTAL"
               class="form-control"
               required>
        <small class="error-text" id="err_monto"></small>



        {{-- ================================================================
           MÉTODO DE PAGO — SELECT
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Método de Pago</h3>

        <select name="METODO_PAGO"
                id="METODO_PAGO"
                class="form-control"
                required>
            <option value="" selected disabled>Seleccione un método...</option>
            <option value="Sinpe">Sinpe</option>
            <option value="Transferencia">Transferencia</option>
            <option value="Efectivo">Efectivo</option>
        </select>

        <small class="error-text" id="err_metodo"></small>



        {{-- BOTÓN GUARDAR --}}
        <div style="text-align:center; margin-top:40px;">
            <button class="btn btn-primary" style="padding:1rem 2.8rem;">
                Guardar Factura
            </button>
        </div>

    </form>

</div>



{{-- ================================================================
   JAVASCRIPT — Buscador + Selección + Validaciones
================================================================ --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    const search = document.getElementById("searchReserva");
    const cards = document.querySelectorAll(".reserva-card");
    const inputReserva = document.getElementById("ID_RESERVA");

    /* =============================================
       BUSCADOR CON FILTRO MEJORADO
    ============================================= */
    search.addEventListener("input", () => {
        const txt = search.value.toLowerCase().trim();

        cards.forEach(card => {

            const nombre = card.dataset.nombre;
            const fecha = card.dataset.fecha;
            const tipo = card.dataset.tipo;

            const coincide =
                nombre.includes(txt) ||
                fecha.includes(txt) ||
                tipo.includes(txt);

            // mostrar solo si coincide
            card.style.display = coincide ? "block" : "none";
        });
    });

    /* =============================================
       SELECCIÓN DE RESERVA
    ============================================= */
    cards.forEach(card => {
        card.addEventListener("click", () => {

            cards.forEach(c => c.classList.remove("selected-reserva"));
            card.classList.add("selected-reserva");

            inputReserva.value = card.dataset.id;
            search.value = card.querySelector(".reserva-title").textContent;

            document.getElementById("err_reserva").textContent = "";
        });
    });


    /* =============================================
       VALIDACIONES
    ============================================= */
    function show(id,msg){ document.getElementById(id).textContent = msg; }
    function clear(id){ document.getElementById(id).textContent = ""; }

    FECHA_EMISION.addEventListener("change", e => {
        e.target.value === "" ? show("err_fecha","Seleccione una fecha válida.") : clear("err_fecha");
    });

    MONTO_TOTAL.addEventListener("input", e => {
        (e.target.value === "" || e.target.value < 0)
            ? show("err_monto","Debe ingresar un monto válido.")
            : clear("err_monto");
    });

    METODO_PAGO.addEventListener("change", e => {
        e.target.value === "" ? show("err_metodo","Seleccione un método válido.") : clear("err_metodo");
    });

});
</script>

@endsection
