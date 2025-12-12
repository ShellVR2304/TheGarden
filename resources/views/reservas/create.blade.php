@extends('layouts.app')
@section('titulo','Crear Reserva')

@section('contenido')

<div class="card-translucent">

    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('reservas.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Crear Reserva</h2>

    <form action="{{ route('reservas.store') }}" method="POST" id="formReserva">
        @csrf


        {{-- ================================================================
           CLIENTE — LISTA + BUSCADOR ESTÁNDAR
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
                 data-nombre="{{ strtolower($c->NOMBRE) }}">
                <span class="cliente-nombre">{{ $c->NOMBRE }}</span>
                <span class="cliente-telefono">{{ $c->TELEFONO }}</span>
            </div>
            @endforeach
        </div>

        <input type="hidden" name="ID_CLIENTE" id="ID_CLIENTE">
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
               min="{{ date('Y-m-d') }}"
               required>
        <small class="error-text" id="err_fecha"></small>




        {{-- ================================================================
           DETALLES DEL EVENTO
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Detalles del Evento</h3>

        <label>Tipo de Evento</label>
        <input type="text"
               name="TIPO_EVENTO"
               id="TIPO_EVENTO"
               maxlength="150"
               class="form-control"
               required>
        <small class="error-text" id="err_tipo"></small>

        <label class="mt-2">Monto Total</label>
        <input type="number"
               name="MONTO_TOTAL"
               id="MONTO_TOTAL"
               step="0.01"
               min="0"
               class="form-control"
               required>
        <small class="error-text" id="err_monto"></small>

        <label class="mt-2">Estado</label>
        <select name="ESTADO" id="ESTADO" class="form-control">
            <option value="Pendiente">Pendiente</option>
            <option value="Confirmada">Confirmada</option>
            <option value="Cancelada">Cancelada</option>
        </select>




        {{-- ================================================================
           MOBILIARIO — NUEVO DISEÑO COMPACTO
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:35px;">Mobiliario</h3>

        <div class="mobiliario-grid">
            @foreach($mobiliarios as $m)
            <div class="mob-card" data-id="{{ $m->ID_MOBILIARIO }}">
                <i class="fa-solid fa-chair mob-icon"></i>
                <p class="mob-text">{{ $m->TIPO }}</p>
            </div>
            @endforeach
        </div>

        <div id="mobInputs"></div>
        <small class="error-text" id="err_mobiliario"></small>




        {{-- ================================================================
           BOTÓN GUARDAR
        ================================================================= --}}
        <div style="text-align:center; margin-top:45px;">
            <button type="submit" class="btn btn-primary" style="padding:1rem 2.8rem;">
                Guardar Reserva
            </button>
        </div>

    </form>
</div>




<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ======================================================
       CLIENTE — LISTA + BUSCADOR
    ====================================================== */
    const rows = document.querySelectorAll(".cliente-row");
    const inputCliente = document.getElementById("ID_CLIENTE");
    const search = document.getElementById("searchCliente");

    rows.forEach(row => {
        row.addEventListener("click", () => {

            rows.forEach(r => r.classList.remove("selected"));
            row.classList.add("selected");

            inputCliente.value = row.dataset.id;
            document.getElementById("err_cliente").textContent = "";
        });
    });

    search.addEventListener("input", () => {
        const txt = search.value.toLowerCase();

        rows.forEach(row => {
            row.style.display = row.dataset.nombre.includes(txt)
                                ? "flex"
                                : "none";
        });
    });



    /* ======================================================
       MOBILIARIO SELECCIONABLE
    ====================================================== */
    const cards = document.querySelectorAll(".mob-card");
    const mobInputs = document.getElementById("mobInputs");

    cards.forEach(card => {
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

            const count = document.querySelectorAll('.mob-selected').length;

            document.getElementById("err_mobiliario").textContent =
                count === 0 ? "Debe seleccionar al menos un mobiliario." : "";
        });
    });



    /* ======================================================
       VALIDACIONES REALES EN TIEMPO REAL
    ====================================================== */
    function show(id,msg){
        document.getElementById(id).textContent = msg;
    }
    function clear(id){ show(id,""); }

    FECHA_EVENTO.addEventListener("change", e=>{
        const hoy = "{{ date('Y-m-d') }}";
        e.target.value < hoy ? show("err_fecha","La fecha no puede ser menor a hoy.") : clear("err_fecha");
    });

    TIPO_EVENTO.addEventListener("input", e=>{
        e.target.value.trim()==="" ? show("err_tipo","Debe indicar el tipo de evento.") : clear("err_tipo");
    });

    MONTO_TOTAL.addEventListener("input", e=>{
        (e.target.value==="" || e.target.value<0)
            ? show("err_monto","Debe ingresar un monto válido.")
            : clear("err_monto");
    });

});
</script>

@endsection
