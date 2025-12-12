@extends('layouts.app')
@section('titulo','Reporte de Mobiliario')

@section('contenido')

<div class="card-translucent">

    <h2>Reporte de Mobiliario</h2>

    <a href="{{ route('reportes.index') }}" class="btn btn-secondary" style="margin-bottom:20px;">
        ← Volver a Reportes
    </a>

    <table class="tabla-reportes">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th class="monto">Precio Unitario</th>
            </tr>
        </thead>

        <tbody>
        @foreach($mobiliario as $m)
            <tr>
                <td data-label="ID">{{ $m->ID_MOBILIARIO }}</td>
                <td data-label="Tipo">{{ $m->TIPO }}</td>
                <td data-label="Cantidad">{{ $m->CANTIDAD }}</td>
                <td data-label="Precio" class="monto">
                    ₡{{ number_format($m->PRECIO_UNITARIO, 2) }}
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

</div>

@endsection
