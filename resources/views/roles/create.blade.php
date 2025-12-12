@extends('layouts.app')
@section('titulo','Crear Rol')

@section('contenido')

<div class="card-translucent card-form">

    <!-- Botón volver -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Crear Rol</h2>

    <form action="{{ route('roles.store') }}" method="POST" id="formRol">
        @csrf


        {{-- ================================================================
           NOMBRE DEL ROL
        ================================================================= --}}
        <label class="mt-3">Nombre del Rol</label>
        <input type="text"
               name="NOMBRE"
               id="NOMBRE"
               class="form-control"
               maxlength="100"
               required>
        <small class="error-text" id="err_nombre"></small>


        {{-- ================================================================
           DESCRIPCIÓN
        ================================================================= --}}
        <label class="mt-3">Descripción</label>
        <input type="text"
               name="DESCRIPCION"
               id="DESCRIPCION"
               class="form-control"
               maxlength="200">
        <small class="error-text" id="err_descripcion"></small>


        {{-- ================================================================
           PERMISOS DEL ROL
        ================================================================= --}}
        <h3 class="section-title" style="margin-top:30px;">Permisos del Rol</h3>

        <div class="permissions-grid">
            @foreach($vistas as $v)
            <label class="perm-card">
                <input type="checkbox" name="vistas[]" value="{{ $v->ID_VISTA }}">
                <span class="perm-text">{{ ucfirst($v->NOMBRE) }}</span>
            </label>
            @endforeach
        </div>

        <small class="error-text" id="err_permisos"></small>


        {{-- BOTÓN GUARDAR --}}
        <div style="text-align:center; margin-top:35px;">
            <button class="btn btn-primary" style="padding:1rem 2.8rem;">
                Crear Rol
            </button>
        </div>

    </form>

</div>




{{-- ================================================================
   VALIDACIONES EN TIEMPO REAL — JS
================================================================ --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    function showError(id, msg){
        document.getElementById(id).textContent = msg;
    }

    function clearError(id){
        document.getElementById(id).textContent = "";
    }


    /* ======================================================
       VALIDAR NOMBRE
    ====================================================== */
    const nombre = document.getElementById("NOMBRE");
    nombre.addEventListener("input", e => {
        const val = e.target.value.trim();

        if(val.length < 3){
            showError("err_nombre", "Debe tener al menos 3 caracteres.");
        }
        else if(val.length > 100){
            showError("err_nombre", "Máximo permitido: 100 caracteres.");
        }
        else clearError("err_nombre");
    });


    /* ======================================================
       VALIDAR DESCRIPCIÓN
    ====================================================== */
    const desc = document.getElementById("DESCRIPCION");
    desc.addEventListener("input", e => {
        const val = e.target.value.trim();

        if(val.length > 200){
            showError("err_descripcion", "Máximo permitido: 200 caracteres.");
        }
        else clearError("err_descripcion");
    });


    /* ======================================================
       VALIDAR PERMISOS — DEBE ELEGIR 1
    ====================================================== */
    const checks = document.querySelectorAll("input[name='vistas[]']");

    checks.forEach(ch => {
        ch.addEventListener("change", () => {

            const total = document.querySelectorAll("input[name='vistas[]']:checked").length;

            if(total === 0){
                showError("err_permisos", "Debes seleccionar al menos un permiso.");
            }
            else {
                clearError("err_permisos");
            }
        });
    });

});
</script>

@endsection
