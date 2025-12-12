@extends('layouts.app')
@section('titulo','Reporte de Facturas')

@section('contenido')

<div class="card-translucent">

    <h2>Reporte de Facturas</h2>

    <a href="{{ route('reportes.index') }}"
       class="btn btn-secondary"
       style="margin-bottom:20px;">
        ← Volver a Reportes
    </a>

    <h3 style="color:var(--color-lime-pop); margin-bottom:15px;">
        Total facturado: ₡{{ number_format($total,2) }}
    </h3>

    <table class="tabla-reportes">
        <thead>
            <tr>
                <th>ID Factura</th>
                <th>ID Reserva</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Método</th>
                <th class="monto">Monto</th>
            </tr>
        </thead>

        <tbody>
        @foreach($facturas as $f)
            <tr>
                <td data-label="ID Factura">{{ $f->ID_FACTURA }}</td>
                <td data-label="ID Reserva">{{ $f->ID_RESERVA }}</td>
                <td data-label="Cliente">{{ $f->reserva->cliente->NOMBRE ?? 'N/A' }}</td>
                <td data-label="Fecha">{{ $f->FECHA_EMISION }}</td>
                <td data-label="Método">{{ $f->METODO_PAGO }}</td>
                <td data-label="Monto" class="monto">₡{{ number_format($f->MONTO_TOTAL,2) }}</td>
            </tr>
        @endforeach
        </tbody>

    </table>

</div>

@endsection
