@extends('layouts.app')

@section('titulo', 'Inicio')

@section('content')

<div class="content-box">

    <h1 style="font-size:2rem; font-weight:600; margin-bottom: .5rem;">
        Bienvenido al sistema The Garden
    </h1>

    <p style="font-size:1.05rem; margin-bottom:2rem;">
        Panel general del sistema de reservas, clientes, mobiliario, facturación y control interno.
    </p>

    <div class="botonera-grid">

        <a href="{{ route('clientes.index') }}" class="btn-panel">
            <div class="btn-title">Clientes</div>
            <div class="btn-desc">Administrar clientes</div>
        </a>

        <a href="{{ route('reservas.index') }}" class="btn-panel">
            <div class="btn-title">Reservas</div>
            <div class="btn-desc">Gestionar eventos</div>
        </a>

        <a href="{{ route('mobiliario.index') }}" class="btn-panel">
            <div class="btn-title">Mobiliario</div>
            <div class="btn-desc">Control de inventario</div>
        </a>

        <a href="{{ route('facturas.index') }}" class="btn-panel">
            <div class="btn-title">Facturación</div>
            <div class="btn-desc">Registrar y consultar facturas</div>
        </a>

        <a href="{{ route('roles.index') }}" class="btn-panel">
            <div class="btn-title">Roles</div>
            <div class="btn-desc">Administrar permisos</div>
        </a>

        <a href="{{ route('usuarios.index') }}" class="btn-panel">
            <div class="btn-title">Usuarios</div>
            <div class="btn-desc">Gestión interna del sistema</div>
        </a>

        <a href="{{ route('bitacora_sesiones.index') }}" class="btn-panel">
            <div class="btn-title">Bitácora de Sesiones</div>
            <div class="btn-desc">Actividades de ingreso</div>
        </a>

        <a href="{{ route('bitacora_movimientos.index') }}" class="btn-panel">
            <div class="btn-title">Bitácora de Movimientos</div>
            <div class="btn-desc">Cambios en entidades</div>
        </a>

    </div>

</div>

@endsection
