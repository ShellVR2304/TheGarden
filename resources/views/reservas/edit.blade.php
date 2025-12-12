@extends('layouts.app')
@section('titulo','Editar Reserva')

@section('contenido')

<div class="card-translucent card-form">

    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('reservas.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Editar Reserva</h2>

    <form action="{{ route('reservas.update', $reserva->ID_RESERVA) }}" method="POST" id="formReserva">
        @csrf
        @method('PUT')


        {{-- ================================================================
           CLIENTE — LISTA + BUSCADOR (MISMO DISEÑO QUE CREAR)
        ================================================================= --}}
        <h3 class="section-title">Seleccione un cliente</h3>

        <div class="search-wrapper" style="margin-bottom: 10px;">
            <i class="fa fa-search search-icon"></i>
            <input type="text"
                   id="searchCliente"
                   class="search-input"
                   placeholder="Buscar cliente por nombre...">
        </div>

        <div class="cliente-list-compact" id="clienteList">
            @foreach($clientes as $c)
            <div class="cliente-row"
                 data-id="{{ $c->ID_CLIENTE }}"
                 data-nombre="{{ strtolower($c->NOMBRE) }}"
                 style="display:none;">
                <span class="cliente-nombre">{{ $c->NOMBRE }}</span>
                <span class="cliente-telefono">{{ $c->TELEFONO }}</span>
            </div>
            @endforeach
        </div>

        <input type="hidden" name="ID_CLIENTE" id="ID_CLIENTE" value="{{ $reserva->ID_CLIENTE }}">
        <small class="error-text" id="err_cliente"></small>




        {{-- ================================================================
           FECHA DEL EVENTO
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Fecha del Evento</h3>

        <label>Fecha del Evento</label>
        <input type="date"
               name="FECHA_EVENTO"
               id="FECHA_EVENTO"
               class="form-control"
               value="{{ $reserva->FECHA_EVENTO }}"
               min="{{ date('Y-m-d') }}"
               required>
        <small class="error-text" id="err_fecha"></small>




        {{-- ================================================================
           DETALLES
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Detalles del Evento</h3>

        <label>Tipo de Evento</label>
        <input type="text"
               name="TIPO_EVENTO"
               id="TIPO_EVENTO"
               class="form-control"
               maxlength="150"
               value="{{ $reserva->TIPO_EVENTO }}"
               required>
        <small class="error-text" id="err_tipo"></small>

        <label class="mt-2">Monto Total</label>
        <input type="number"
               name="MONTO_TOTAL"
               id="MONTO_TOTAL"
               step="0.01"
               min="0"
               class="form-control"
               value="{{ $reserva->MONTO_TOTAL }}"
               required>
        <small class="error-text" id="err_monto"></small>

        <label class="mt-2">Estado</label>
        <select name="ESTADO" id="ESTADO" class="form-control">
            <option {{ $reserva->ESTADO=='Pendiente'?'selected':'' }}>Pendiente</option>
            <option {{ $reserva->ESTADO=='Confirmada'?'selected':'' }}>Confirmada</option>
            <option {{ $reserva->ESTADO=='Cancelada'?'selected':'' }}>Cancelada</option>
        </select>




        {{-- ================================================================
           MOBILIARIO (MISMO DISEÑO COMPACTO)
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Mobiliario</h3>

        <div class="mobiliario-grid">
            @foreach($mobiliarios as $m)
            <div class="mob-card {{ in_array($m->ID_MOBILIARIO,$seleccionados) ? 'mob-selected' : '' }}"
                 data-id="{{ $m->ID_MOBILIARIO }}">
                <i class="fa-solid fa-chair mob-icon"></i>
                <p class="mob-text">{{ $m->TIPO }}</p>
            </div>
            @endforeach
        </div>

        <div id="mobInputs">
            @foreach($seleccionados as $id)
                <input type="hidden" name="mobiliarios[]" value="{{ $id }}" id="mob_{{ $id }}">
            @endforeach
        </div>
        <small class="error-text" id="err_mobiliario"></small>




        {{-- ================================================================
           BOTÓN GUARDAR
        ================================================================= --}}
        <div style="text-align:center; margin-top:45px;">
            <button type="submit" class="btn btn-primary" style="padding:1rem 2.8rem;">
                Actualizar Reserva
            </button>
        </div>

    </form>
</div>




<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ======================================================
       CLIENTE — FILTRO Y SELECCIÓN
    ====================================================== */
    const rows = document.querySelectorAll(".cliente-row");
    const search = document.getElementById("searchCliente");
    const inputCliente = document.getElementById("ID_CLIENTE");

    // Preseleccionar el cliente actual
    rows.forEach(row => {
        if (row.dataset.id == inputCliente.value) {
            row.style.display = "flex";
            row.classList.add("selected");
            search.value = row.querySelector(".cliente-nombre").textContent;
        }
    });

    // Selección
    rows.forEach(row => {
        row.addEventListener("click", () => {
            rows.forEach(r => r.classList.remove("selected"));
            row.classList.add("selected");
            inputCliente.value = row.dataset.id;
            document.getElementById("err_cliente").textContent = "";
        });
    });

    // Filtrar clientes
    search.addEventListener("input", () => {
        const txt = search.value.toLowerCase();

        rows.forEach(row => {
            const match = row.dataset.nombre.includes(txt);
            row.style.display = match ? "flex" : "none";
        });
    });



    /* ======================================================
       VALIDAR FECHA OCUPADA — EN VIVO
    ====================================================== */
    const FECHA_EVENTO = document.getElementById("FECHA_EVENTO");

    const fechasOcupadas = @json($fechasOcupadas); // viene del controlador

    FECHA_EVENTO.addEventListener("change", e => {
        const fecha = e.target.value;

        // Permitir seleccionar su propia fecha al editar
        const fechaActual = "{{ $reserva->FECHA_EVENTO }}";

        if (fecha !== fechaActual && fechasOcupadas.includes(fecha)) {
            document.getElementById("err_fecha").textContent =
                "Esa fecha no puede seleccionarse porque ya pertenece a otra reserva.";
        } else {
            document.getElementById("err_fecha").textContent = "";
        }
    });



    /* ======================================================
       VALIDACIONES GENERALES
    ====================================================== */

    function show(id,msg){ document.getElementById(id).textContent = msg; }
    function clear(id){ show(id,""); }

    TIPO_EVENTO.addEventListener("input", e=>{
        e.target.value.trim()===""
            ? show("err_tipo","Debe indicar el tipo de evento.")
            : clear("err_tipo");
    });

    MONTO_TOTAL.addEventListener("input", e=>{
        (e.target.value==="" || e.target.value<0)
            ? show("err_monto","Debe ingresar un monto válido.")
            : clear("err_monto");
    });



    /* ======================================================
       MOBILIARIO SELECCIONABLE
    ====================================================== */
    const mobCards = document.querySelectorAll(".mob-card");
    const mobInputs = document.getElementById("mobInputs");

    mobCards.forEach(card => {
        card.addEventListener("click", () => {

            card.classList.toggle("mob-selected");
            const id = card.dataset.id;

            if(card.classList.contains("mob-selected")){
                let input = document.createElement("input");
                input.type = "hidden";
                input.name = "mobiliarios[]";
                input.value = id;
                input.id = "mob_" + id;
                mobInputs.appendChild(input);
            } else {
                const old = document.getElementById("mob_" + id);
                if(old) old.remove();
            }
        });
    });

});
</script>

@endsection
