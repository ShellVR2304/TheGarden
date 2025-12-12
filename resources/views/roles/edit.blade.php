@extends('layouts.app')
@section('titulo','Editar Rol')

@section('contenido')

<div class="card-translucent">

    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">← Volver</a>
    </div>

    <h2>Editar Rol</h2>

    <form action="{{ route('roles.update', $rol->ID_ROL) }}" method="POST" id="formRol">
        @csrf
        @method('PUT')

        <label class="mt-3">Nombre del Rol</label>
        <input 
            type="text" 
            name="NOMBRE" 
            id="NOMBRE"
            value="{{ $rol->NOMBRE }}"
            class="form-control"
            required>
        <small class="error-text" id="err_nombre"></small>

        <label class="mt-3">Descripción</label>
        <input 
            type="text" 
            name="DESCRIPCION" 
            id="DESCRIPCION"
            value="{{ $rol->DESCRIPCION }}"
            class="form-control">
        <small class="error-text" id="err_desc"></small>

        <h3 class="section-title" style="margin-top:35px;">Permisos del Rol</h3>

        <div class="permissions-grid" id="permisosGrid">
            @foreach($vistas as $v)
                <label class="perm-item">
                    <input 
                        type="checkbox" 
                        name="vistas[]" 
                        value="{{ $v->ID_VISTA }}"
                        {{ in_array($v->ID_VISTA, $permisosActuales) ? 'checked' : '' }}>
                    <span>{{ ucfirst($v->NOMBRE) }}</span>
                </label>
            @endforeach
        </div>

        <small class="error-text" id="err_permisos"></small>

        <div style="text-align:center; margin-top:40px;">
            <button class="btn btn-primary" style="padding:1rem 2.5rem;">
                Actualizar Rol
            </button>
        </div>

    </form>

</div>

@endsection
