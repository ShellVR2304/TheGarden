@extends('layouts.app')
@section('titulo','Reporte de Reservas')

@section('contenido')

<div class="card-translucent">

    <h2>Reporte de Reservas</h2>

    <a href="{{ route('reportes.index') }}" class="btn btn-secondary" style="margin-bottom:20px;">
        ← Volver a Reportes
    </a>

    <table class="tabla-reportes">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha Evento</th>
                <th>Tipo</th>
                <th class="monto">Monto</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
        @foreach($reservas as $r)
            <tr>
                <td data-label="ID">{{ $r->ID_RESERVA }}</td>

                <td data-label="Cliente">
                    {{ $r->cliente->NOMBRE ?? 'N/A' }}
                </td>

                <td data-label="Fecha Evento">
                    {{ $r->FECHA_EVENTO }}
                </td>

                <td data-label="Tipo">
                    {{ $r->TIPO_EVENTO }}
                </td>

                <td data-label="Monto" class="monto">
                    ₡{{ number_format($r->MONTO_TOTAL, 2) }}
                </td>

                <td data-label="Estado">
                    {{ $r->ESTADO }}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

@endsection
