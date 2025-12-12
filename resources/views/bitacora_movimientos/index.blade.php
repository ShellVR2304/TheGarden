@extends('layouts.app')

@section('titulo', 'Bitácora de Movimientos')

@section('contenido')

@php
use App\Models\Mobiliario;


function limpiarSoloTipos($arr) {

    if (!is_array($arr)) return [];

    $resultado = [];

    foreach ($arr as $item) {

        if (!is_array($item)) {
            $mob = Mobiliario::find($item);
            $resultado[] = $mob ? $mob->TIPO : "Desconocido";
        }

        else {
            $resultado[] = $item['TIPO'] ?? "Desconocido";
        }
    }

    return $resultado;
}
@endphp



<div style="width:100%; max-width:1500px; margin:auto; display:flex; flex-direction:column; gap:2.5rem;">


    {{-- ======================================================
         FILTROS
    ======================================================= --}}
    <div class="card-translucent">

        <h2 style="margin-bottom:1.5rem;">Bitácora de Movimientos</h2>

        <form method="GET" action="{{ route('bitacora_movimientos.index') }}">

            <div class="search-actions" style="margin-bottom:1.2rem;">

                <div class="search-wrapper">
                    <i class="fa fa-search search-icon"></i>
                    <input type="text"
                           name="buscar"
                           class="search-input"
                           placeholder="Buscar en acción, tabla, datos previos..."
                           value="{{ request('buscar') }}">
                </div>

                <button type="submit" class="btn btn-primary">Aplicar filtros</button>

                <a href="{{ route('bitacora_movimientos.index') }}" class="btn btn-secondary">
                    Limpiar
                </a>

                <a href="{{ route('bitacora_movimientos.excel', request()->all()) }}"
                   class="btn btn-primary"
                   style="background:var(--color-lime-pop); color:#000; font-weight:800;">
                    <i class="fa fa-file-excel"></i> Exportar Excel
                </a>

            </div>


            {{-- GRID DE FILTROS --}}
            <div class="filtros-grid">

                <div>
                    <label>ID Usuario</label>
                    <input type="number" name="usuario" class="form-control" value="{{ request('usuario') }}">
                </div>

                <div>
                    <label>Acción</label>
                    <input type="text" name="accion" class="form-control"
                           placeholder="CREAR / EDITAR / ELIMINAR"
                           value="{{ request('accion') }}">
                </div>

                <div>
                    <label>Tabla afectada</label>
                    <input type="text" name="tabla" class="form-control"
                           placeholder="reservas / usuarios / mobiliario..."
                           value="{{ request('tabla') }}">
                </div>

                <div>
                    <label>Desde</label>
                    <input type="date" name="desde" class="form-control" value="{{ request('desde') }}">
                </div>

                <div>
                    <label>Hasta</label>
                    <input type="date" name="hasta" class="form-control" value="{{ request('hasta') }}">
                </div>

            </div>

        </form>
    </div>



    {{-- ======================================================
         TABLA DE RESULTADOS
    ======================================================= --}}
    <div class="card-translucent">

        <h2 style="margin-bottom:1.5rem;">Resultados</h2>

        <div class="table-responsive" style="border-radius:20px;">

            <table class="table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ID Usuario</th>
                        <th>Fecha y Hora</th>
                        <th>Tabla</th>
                        <th>Acción</th>
                        <th>Antes</th>
                        <th>Después</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($movimientos as $m)

                        @php
                            $antes = $m->DATO_ANTES ? json_decode($m->DATO_ANTES, true) : null;
                            $despues = $m->DATO_DESPUES ? json_decode($m->DATO_DESPUES, true) : null;
                        @endphp

                        <tr>

                            <td data-label="ID">{{ $m->ID_MOVIMIENTO }}</td>
                            <td data-label="Usuario">{{ $m->ID_USUARIO }}</td>
                            <td data-label="Fecha">{{ $m->FECHA_HORA }}</td>
                            <td data-label="Tabla">{{ $m->TABLA_AFECTADA }}</td>
                            <td data-label="Acción"><span class="badge">{{ $m->ACCION }}</span></td>


                            {{-- =======================
                                 DATO ANTES
                            ======================== --}}
                            <td data-label="Antes">

                                @if(!$antes)
                                    <span style="opacity:.6;">N/A</span>
                                @else

                                    @foreach($antes as $key => $value)

                                        {{-- MOBILIARIOS --}}
                                        @if($key === 'mobiliarios' && is_array($value))

                                            @php $tipos = limpiarSoloTipos($value); @endphp

                                            <div class="json-title">Mobiliarios</div>

                                            @foreach($tipos as $t)
                                                <div class="json-line">
                                                    <span class="json-key">Tipo</span>
                                                    <span class="json-value">{{ $t }}</span>
                                                </div>
                                            @endforeach

                                        {{-- RESERVA --}}
                                        @elseif($key === 'reserva' && is_array($value))
                                            <div class="json-title">Reserva</div>

                                            @foreach($value as $campo => $val)
                                                @if(!is_array($val) && $campo !== 'mobiliarios')
                                                    <div class="json-line">
                                                        <span class="json-key">{{ $campo }}</span>
                                                        <span class="json-value">{{ $val }}</span>
                                                    </div>
                                                @endif
                                            @endforeach

                                        {{-- OTROS CAMPOS --}}
                                        @elseif(!is_array($value))
                                            <div class="json-line">
                                                <span class="json-key">{{ $key }}</span>
                                                <span class="json-value">{{ $value }}</span>
                                            </div>
                                        @endif

                                    @endforeach

                                @endif

                            </td>


                            {{-- =======================
                                 DATO DESPUÉS
                            ======================== --}}
                            <td data-label="Después">

                                @if(!$despues)
                                    <span style="opacity:.6;">N/A</span>
                                @else

                                    @foreach($despues as $key => $value)

                                        {{-- MOBILIARIOS --}}
                                        @if($key === 'mobiliarios' && is_array($value))

                                            @php $tipos = limpiarSoloTipos($value); @endphp

                                            <div class="json-title">Mobiliarios</div>

                                            @foreach($tipos as $t)
                                                <div class="json-line">
                                                    <span class="json-key">Tipo</span>
                                                    <span class="json-value">{{ $t }}</span>
                                                </div>
                                            @endforeach

                                        {{-- RESERVA --}}
                                        @elseif($key === 'reserva' && is_array($value))
                                            <div class="json-title">Reserva</div>

                                            @foreach($value as $campo => $val)
                                                @if(!is_array($val) && $campo !== 'mobiliarios')
                                                    <div class="json-line">
                                                        <span class="json-key">{{ $campo }}</span>
                                                        <span class="json-value">{{ $val }}</span>
                                                    </div>
                                                @endif
                                            @endforeach

                                        {{-- OTROS CAMPOS --}}
                                        @elseif(!is_array($value))
                                            <div class="json-line">
                                                <span class="json-key">{{ $key }}</span>
                                                <span class="json-value">{{ $value }}</span>
                                            </div>
                                        @endif

                                    @endforeach

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>
        </div>

        <div style="margin-top:25px; display:flex; justify-content:center;">
            {{ $movimientos->appends(request()->all())->links() }}
        </div>

    </div>

</div>


<style>
.json-title {
    font-weight: bold;
    color: var(--color-lime-pop);
    margin-bottom: .35rem;
}

.json-line {
    display: flex;
    justify-content: space-between;
    padding: 4px 0;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.json-line:last-child {
    border-bottom: none;
}

.json-key {
    font-weight: 700;
}

.json-value {
    text-align: right;
    opacity: .9;
}
</style>

@endsection
