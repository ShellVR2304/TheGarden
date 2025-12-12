@extends('layouts.app')
@section('titulo','Reportes')

@section('contenido')

<div class="card-translucent">

    <h2>Panel de Reportes</h2>
    <hr style="border-color:rgba(255,255,255,0.2); margin-bottom:20px;">

    <div style="display:flex; flex-direction:column; gap:15px; max-width:350px; margin:auto;">

        <a href="{{ route('reportes.reservas') }}" class="btn btn-primary">
            Reporte de Reservas
        </a>

        <a href="{{ route('reportes.mobiliario') }}" class="btn btn-primary">
            Reporte de Mobiliario
        </a>

        <a href="{{ route('reportes.facturas') }}" class="btn btn-primary">
            Reporte de Facturas
        </a>

    </div>

</div>

@endsection
