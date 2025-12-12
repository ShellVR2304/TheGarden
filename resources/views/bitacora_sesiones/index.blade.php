@extends('layouts.app')
@section('titulo', 'Bitácora de Sesiones')

@section('contenido')

<div style="width:100%; display:flex; flex-direction:column; gap:2rem;">

    {{-- ============================================================
         FILTROS
    ============================================================ --}}
    <div class="card-translucent">

        <h2>Bitácora de Sesiones</h2>

        <form method="GET" action="{{ route('bitacora_sesiones.index') }}">

            <div class="search-actions">

                {{-- BUSCADOR GENERAL --}}
                <div class="search-wrapper">
                    <i class="fa fa-search search-icon"></i>
                    <input type="text"
                           name="buscar"
                           class="search-input"
                           placeholder="Buscar por usuario o ID..."
                           value="{{ request('buscar') }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    Aplicar
                </button>

                <a href="{{ route('bitacora_sesiones.index') }}" class="btn btn-secondary">
                    Limpiar
                </a>

                <a href="{{ route('bitacora_sesiones.excel', request()->all()) }}"
                   class="btn btn-primary">
                    <i class="fa fa-file-excel"></i> Excel
                </a>

            </div>

            {{-- FILTROS ESPECÍFICOS --}}
            <div class="filtros-grid" style="margin-top:15px;">
                <div>
                    <label>ID Usuario</label>
                    <input type="number"
                           class="form-control"
                           name="usuario"
                           value="{{ request('usuario') }}">
                </div>

                <div>
                    <label>Desde</label>
                    <input type="date"
                           class="form-control"
                           name="desde"
                           value="{{ request('desde') }}">
                </div>

                <div>
                    <label>Hasta</label>
                    <input type="date"
                           class="form-control"
                           name="hasta"
                           value="{{ request('hasta') }}">
                </div>
            </div>

        </form>

    </div>



    {{-- ============================================================
         TABLA
    ============================================================ --}}
    <div class="card-translucent">

        <h2>Sesiones Registradas</h2>

        <div class="table-responsive">
            <table class="table tabla-sesiones">
                <thead>
                    <tr>
                        <th>ID Sesión</th>
                        <th>ID Usuario</th>
                        <th>Usuario</th>
                        <th>Hora Ingreso</th>
                        <th>Hora Salida</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($sesiones as $s)
                    <tr>

                        <td data-label="ID Sesión">{{ $s->ID_SESION }}</td>
                        <td data-label="ID Usuario">{{ $s->ID_USUARIO }}</td>
                        <td data-label="Usuario">{{ $s->NOMBRE_USUARIO }}</td>
                        <td data-label="Hora Ingreso">{{ $s->HORA_INGRESO }}</td>

                        <td data-label="Hora Salida">
                            @if ($s->HORA_SALIDA)
                                {{ $s->HORA_SALIDA }}
                            @else
                                <span class="badge">Activa</span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        {{-- PAGINACIÓN --}}
        <div style="margin-top:20px;">
            {{ $sesiones->appends(request()->all())->links() }}
        </div>

    </div>

</div>

@endsection



{{-- ============================================================
     RESPONSIVE — CONVERTIR TABLA EN CARDS EN MÓVIL
============================================================ --}}
@push('styles')
<style>

@media (max-width: 780px) {

    /* Oculta encabezado */
    .tabla-sesiones thead {
        display: none;
    }

    /* Cada fila se convierte en una tarjeta */
    .tabla-sesiones tbody tr {
        display: block;
        background: rgba(0,0,0,0.55);
        border-radius: 15px;
        margin-bottom: 18px;
        padding: 18px;
        border: 1px solid rgba(255,255,255,0.15);
        box-shadow: 0 4px 10px rgba(0,0,0,0.35);
    }

    /* Cada celda alineada como etiqueta:valor */
    .tabla-sesiones tbody tr td {
        display: flex;
        justify-content: flex-start;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        font-size: 1rem;
        color: white;
    }

    /* Último sin borde */
    .tabla-sesiones tbody tr td:last-child {
        border-bottom: none;
    }

    /* Etiquetas */
    .tabla-sesiones tbody tr td::before {
        content: attr(data-label);
        font-weight: 700;
        min-width: 140px;
        color: var(--color-lime-pop);
    }
}

</style>
@endpush
