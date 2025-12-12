@extends('layouts.app')
@section('titulo','Gestionar Reservas')

@section('contenido')

{{-- ===============================================================
   CALENDARIO (PLEGABLE / EXPANDIBLE)
================================================================ --}}
<div class="card-translucent" id="seccionCalendario">

    <h2 style="display:flex; justify-content:space-between; align-items:center;">

        <span>
            <i class="fa-solid fa-calendar-days" style="margin-right:8px;"></i>
            Calendario de Reservas
        </span>

        <button id="toggleCalendar"
                class="btn btn-secondary"
                style="padding:0.4rem 1rem; font-size:0.9rem;">
            <i class="fa-solid fa-calendar-minus"></i>
            Ocultar Calendario
        </button>

    </h2>

    <div id="calendarContainer"
         style="
            background:rgba(0,0,0,0.35);
            border-radius:15px;
            padding:15px;
            backdrop-filter:blur(6px);
         ">
        <div id="calendar"></div>
    </div>

</div>

{{-- === BOTÓN FLOTANTE PARA VOLVER A MOSTRAR EL CALENDARIO === --}}
<button id="btnCalendarFloating"
        class="btn btn-primary"
        style="
            position:fixed;
            bottom:25px;
            right:25px;
            z-index:500;
            border-radius:50%;
            width:60px;
            height:60px;
            display:none;
        ">
    <i class="fa-solid fa-calendar-days" style="font-size:1.4rem;"></i>
</button>

<br>

{{-- ===============================================================
   LISTADO DE RESERVAS
================================================================ --}}
<div class="card-translucent">

    <h2>Listado de Reservas</h2>

    <div class="search-actions">

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text"
                id="buscarTexto"
                class="search-input"
                placeholder="Buscar reserva...">
        </div>

        <a href="{{ route('reservas.create') }}" class="btn btn-primary">+ Crear Reserva</a>
    </div>

    <button id="mostrarTodo"
            class="btn btn-secondary"
            style="margin-bottom:15px; display:none;">
        <i class="fa-solid fa-list"></i>
        Mostrar todas las reservas
    </button>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Evento</th>
                    <th>Monto</th>
                    <th>Estado</th>
                    <th>Mobiliario</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody id="tablaReservas">
    @foreach($reservas as $r)
    <tr class="fila-reserva" data-id="{{ $r->ID_RESERVA }}" data-fecha="{{ $r->FECHA_EVENTO }}">

        <td data-label="Cliente">
            {{ $r->cliente->NOMBRE ?? 'Sin cliente' }}
        </td>

        <td data-label="Fecha">
            {{ $r->FECHA_EVENTO }}
        </td>

        <td data-label="Evento">
            {{ $r->TIPO_EVENTO }}
        </td>

        <td data-label="Monto">
            ₡ {{ number_format($r->MONTO_TOTAL, 2) }}
        </td>

        <td data-label="Estado">
            <span class="badge">{{ $r->ESTADO }}</span>
        </td>

        <td data-label="Mobiliario">
            {{ $r->mobiliarios->pluck('TIPO')->implode(', ') }}
        </td>

        <td data-label="Acciones" style="white-space:nowrap;">
            <a href="{{ route('reservas.edit', $r->ID_RESERVA) }}" class="btn btn-edit">Editar</a>

            <form action="{{ route('reservas.destroy', $r->ID_RESERVA) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete">Eliminar</button>
            </form>
        </td>

    </tr>
    @endforeach
</tbody>


        </table>
    </div>

    <div id="paginacionNormal">
        {{ $reservas->links() }}
    </div>

</div>

@endsection



{{-- ===============================================================
   FULLCALENDAR SCRIPTS
================================================================ --}}
@push('scripts')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/main.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/locales/es.global.js"></script>

<style>
.event-alert {
    background:#c4f000;
    color:#000;
    font-size:0.85rem;
    font-weight:900;
    border-radius:50%;
    width:22px;
    height:22px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    cursor:pointer;
}
</style>

<script>

let calendar;
let tablaOriginal = "";
let paginacionOriginal = "";

/* ============================================================
   0. GUARDAR CONTENIDO ORIGINAL DE TABLA + PAGINACIÓN
============================================================ */
document.addEventListener("DOMContentLoaded", function() {
    tablaOriginal = document.getElementById("tablaReservas").innerHTML;
    paginacionOriginal = document.getElementById("paginacionNormal").innerHTML;
});


/* ============================================================
   1. CREAR CALENDARIO
============================================================ */
window.addEventListener('load', function () {

    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',
        locale: 'es',

        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            day: 'Día',
        },

        height: 'auto',
        contentHeight: 'auto',
        fixedWeekCount: false,
        nowIndicator: true,

        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek'
        },

        events: @json($events),

        eventContent() {
            return { html: `<div class="event-alert">!</div>` };
        },

        eventClick(info) {

            const idReserva = info.event.id;
            const todas = @json($todas);
            const tbody = document.getElementById("tablaReservas");
            const pag = document.getElementById("paginacionNormal");
            const btnMostrarTodo = document.getElementById("mostrarTodo");

            pag.style.display = "none";
            btnMostrarTodo.style.display = "inline-block";
            tbody.innerHTML = "";

            todas.forEach(r => {
                if (r.ID_RESERVA == idReserva) {

                    const tipos = (r.mobiliarios || []).map(m => m.TIPO).join(', ');

                    tbody.innerHTML = `
                        <tr class="fila-reserva" data-fecha="${r.FECHA_EVENTO}">
                            <td data-label="Cliente">${r.cliente?.NOMBRE ?? "Sin cliente"}</td>
                            <td data-label="Fecha">${r.FECHA_EVENTO}</td>
                            <td data-label="Evento">${r.TIPO_EVENTO}</td>
                            <td data-label="Monto">₡ ${parseFloat(r.MONTO_TOTAL).toFixed(2)}</td>
                            <td data-label="Estado"><span class="badge">${r.ESTADO}</span></td>
                            <td data-label="Mobiliario">${tipos}</td>
                            <td data-label="Acciones">
                                <a href="/reservas/${r.ID_RESERVA}/edit" class="btn btn-edit">Editar</a>
                                <form action="/reservas/${r.ID_RESERVA}" method="POST" style="display:inline;">
                                    @csrf
                                    @method("DELETE")
                                    <button class="btn btn-delete">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    `;
                }
            });
        }

    });

    calendar.render();
});


/* ============================================================
   2. MOSTRAR / OCULTAR CALENDARIO
============================================================ */
document.addEventListener("DOMContentLoaded", function () {

    const btnToggle = document.getElementById("toggleCalendar");
    const section = document.getElementById("seccionCalendario");
    const btnFloat = document.getElementById("btnCalendarFloating");

    btnToggle.addEventListener("click", function () {
        section.style.display = "none";
        btnFloat.style.display = "flex";
    });

    btnFloat.addEventListener("click", function () {
        section.style.display = "block";
        btnFloat.style.display = "none";

        setTimeout(() => {
            if (calendar) calendar.render();
        }, 250);
    });

});


/* ============================================================
   3. BUSCADOR
============================================================ */
document.addEventListener("DOMContentLoaded", function () {

    const todas = @json($todas);
    const input = document.getElementById("buscarTexto");
    const tbody = document.getElementById("tablaReservas");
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

            const cliente = (r.cliente?.NOMBRE ?? '').toLowerCase();
            const tipo = (r.TIPO_EVENTO ?? '').toLowerCase();
            const id = String(r.ID_RESERVA).toLowerCase();
            const fecha = (r.FECHA_EVENTO ?? '').toLowerCase();
            const estado = (r.ESTADO ?? '').toLowerCase();
            const mobs = (r.mobiliarios || []).map(m => m.TIPO).join(', ').toLowerCase();

            const empieza = t => t.startsWith(filtro);

            if (empieza(cliente) || empieza(tipo) || empieza(id) || empieza(fecha) || empieza(estado) || empieza(mobs)) {

                const tipos = (r.mobiliarios || []).map(m => m.TIPO).join(', ');

                tbody.innerHTML += `
                    <tr class="fila-reserva" data-fecha="${r.FECHA_EVENTO}">
                        <td data-label="Cliente">${r.cliente?.NOMBRE ?? "Sin cliente"}</td>
                        <td data-label="Fecha">${r.FECHA_EVENTO}</td>
                        <td data-label="Evento">${r.TIPO_EVENTO}</td>
                        <td data-label="Monto">₡ ${parseFloat(r.MONTO_TOTAL).toFixed(2)}</td>
                        <td data-label="Estado"><span class="badge">${r.ESTADO}</span></td>
                        <td data-label="Mobiliario">${tipos}</td>
                        <td data-label="Acciones">
                            <a href="/reservas/${r.ID_RESERVA}/edit" class="btn btn-edit">Editar</a>
                            <form action="/reservas/${r.ID_RESERVA}" method="POST" style="display:inline;">
                                @csrf
                                @method("DELETE")
                                <button class="btn btn-delete">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                `;
            }
        });

        enlazarFilas();
    });

});


/* ============================================================
   4. RESTAURAR TABLA
============================================================ */
document.addEventListener("DOMContentLoaded", function () {

    document.getElementById("mostrarTodo").addEventListener("click", function () {
        restaurarTabla();
    });

});

function restaurarTabla() {

    const tbody = document.getElementById("tablaReservas");
    const pag = document.getElementById("paginacionNormal");
    const input = document.getElementById("buscarTexto");
    const btnMostrar = document.getElementById("mostrarTodo");

    tbody.innerHTML = tablaOriginal;
    pag.innerHTML = paginacionOriginal;

    pag.style.display = "block";
    btnMostrar.style.display = "none";
    input.value = "";

    enlazarFilas();
}


/* ============================================================
   5. CLICK EN FILA → MOVER CALENDARIO
============================================================ */
document.addEventListener("DOMContentLoaded", function () {
    enlazarFilas();
});

function enlazarFilas() {

    document.querySelectorAll('.fila-reserva').forEach(fila => {

        fila.addEventListener('click', function () {

            const fecha = this.dataset.fecha;

            if (calendar) calendar.gotoDate(fecha);

        });

    });
}

</script>

@endpush
