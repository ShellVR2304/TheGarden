@extends('layouts.app')
@section('titulo','Editar Factura')

@section('contenido')

<div class="card-translucent">

    <!-- Botón volver -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('facturas.index') }}" class="btn btn-secondary">← Volver</a>
    </div>

    <h2>Editar Factura</h2>

    <form action="{{ route('facturas.update', $factura->ID_FACTURA) }}" method="POST" id="formFactura">
        @csrf
        @method('PUT')


        {{-- ================================================================
            SELECCIONAR RESERVA (BUSCADOR)
        ================================================================= --}}
        <h3 class="section-title">Seleccionar Reserva</h3>

        <div class="search-wrapper" style="margin-bottom:15px;">
            <i class="fa fa-search search-icon"></i>
            <input type="text"
                   id="searchReserva"
                   placeholder="Buscar reserva por nombre o fecha..."
                   class="search-input">
        </div>

        <div class="reserva-list" id="reservaList">
            @foreach($reservas as $r)
            <div class="reserva-card"
                 data-id="{{ $r->ID_RESERVA }}"
                 data-nombre="{{ strtolower($r->cliente->NOMBRE) }}"
                 data-fecha="{{ strtolower($r->FECHA_EVENTO) }}">

                <p class="reserva-title">{{ $r->cliente->NOMBRE }}</p>
                <p class="reserva-sub">
                    Fecha: {{ $r->FECHA_EVENTO }} — {{ $r->TIPO_EVENTO }}
                </p>
            </div>
            @endforeach
        </div>

        <input type="hidden" name="ID_RESERVA" id="ID_RESERVA" value="{{ $factura->ID_RESERVA }}">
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
               value="{{ $factura->FECHA_EMISION }}"
               required>
        <small class="error-text" id="err_fecha"></small>



        {{-- ================================================================
            DETALLES DE FACTURA
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Detalles de Factura</h3>

        <!-- MONTO -->
        <label>Monto Total</label>
        <input type="number"
               step="0.01"
               name="MONTO_TOTAL"
               id="MONTO_TOTAL"
               class="form-control"
               value="{{ $factura->MONTO_TOTAL }}"
               min="0"
               required>
        <small class="error-text" id="err_monto"></small>


        <!-- MÉTODO DE PAGO (SELECT) -->
        <label>Método de Pago</label>
        <select name="METODO_PAGO"
                id="METODO_PAGO"
                class="form-control"
                required>

            <option value="" disabled>Seleccione un método...</option>
            <option value="Sinpe"        {{ $factura->METODO_PAGO == "Sinpe" ? 'selected' : '' }}>Sinpe</option>
            <option value="Transferencia"{{ $factura->METODO_PAGO == "Transferencia" ? 'selected' : '' }}>Transferencia</option>
            <option value="Efectivo"     {{ $factura->METODO_PAGO == "Efectivo" ? 'selected' : '' }}>Efectivo</option>

        </select>
        <small class="error-text" id="err_metodo"></small>




        {{-- ================================================================
            BOTÓN GUARDAR
        ================================================================= --}}
        <div style="text-align:center; margin-top:40px;">
            <button class="btn btn-primary" style="padding:1rem 2.5rem;">
                Actualizar Factura
            </button>
        </div>

    </form>

</div>


{{-- ================================================================
    JS — VALIDACIONES + BUSCADOR + SELECCIÓN
================================================================ --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ======================================================
       SELECCIÓN DE RESERVA
    ====================================================== */
    const cards = document.querySelectorAll(".reserva-card");
    const inputReserva = document.getElementById("ID_RESERVA");
    const selected = "{{ $factura->ID_RESERVA }}";

    cards.forEach(card => {
        if (card.dataset.id === selected) {
            card.classList.add("selected-reserva");
        }

        card.addEventListener("click", () => {
            cards.forEach(c => c.classList.remove("selected-reserva"));
            card.classList.add("selected-reserva");
            inputReserva.value = card.dataset.id;
            document.getElementById("err_reserva").textContent = "";
        });
    });


    /* ======================================================
       BUSCADOR DE RESERVA
    ====================================================== */
    document.getElementById("searchReserva").addEventListener("input", e => {
        const txt = e.target.value.toLowerCase();

        cards.forEach(card => {
            const nombre = card.dataset.nombre;
            const fecha = card.dataset.fecha;

            card.style.display =
                (nombre.includes(txt) || fecha.includes(txt))
                ? "block"
                : "none";
        });
    });


    /* ======================================================
       VALIDACIONES
    ====================================================== */
    function show(id,msg){ document.getElementById(id).textContent = msg; }
    function clear(id){ document.getElementById(id).textContent = ""; }

    METODO_PAGO.addEventListener("change", () => {
        METODO_PAGO.value === ""
            ? show("err_metodo","Seleccione un método válido.")
            : clear("err_metodo");
    });

    MONTO_TOTAL.addEventListener("input", e => {
        e.target.value < 0
            ? show("err_monto","Debe ingresar un monto válido.")
            : clear("err_monto");
    });

    FECHA_EMISION.addEventListener("change", e => {
        e.target.value === ""
            ? show("err_fecha","Debe ingresar una fecha válida.")
            : clear("err_fecha");
    });

});
</script>

@endsection
