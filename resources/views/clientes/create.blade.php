@extends('layouts.app')
@section('titulo','Crear Cliente')

@section('contenido')

<div class="card-translucent">

    <!-- Botón volver -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Crear Cliente</h2>

    <!-- FORMULARIO CREAR CLIENTE -->
    <form action="{{ route('clientes.store') }}" method="POST" id="formCliente">
        @csrf

        {{-- ============================================================
            NOMBRE
        ============================================================ --}}
        <label>Nombre Completo</label>
        <input type="text"
               name="NOMBRE"
               id="NOMBRE"
               value="{{ old('NOMBRE') }}"
               class="form-control"
               required>

        <!-- Error Laravel -->
        @error('NOMBRE')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_nombre"></small>
        @enderror


        {{-- ============================================================
            TELÉFONO
        ============================================================ --}}
        <label>Teléfono</label>
        <input type="text"
               name="TELEFONO"
               id="TELEFONO"
               value="{{ old('TELEFONO') }}"
               class="form-control">

        @error('TELEFONO')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_tel"></small>
        @enderror


        {{-- ============================================================
            CORREO
        ============================================================ --}}
        <label>Correo Electrónico</label>
        <input type="email"
               name="CORREO"
               id="CORREO"
               value="{{ old('CORREO') }}"
               class="form-control">

        @error('CORREO')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_correo"></small>
        @enderror


        {{-- ============================================================
            DIRECCIÓN
        ============================================================ --}}
        <label>Dirección</label>
        <input type="text"
               name="DIRECCION"
               id="DIRECCION"
               value="{{ old('DIRECCION') }}"
               class="form-control">

        @error('DIRECCION')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_direccion"></small>
        @enderror


        {{-- BOTÓN GUARDAR --}}
        <div style="text-align:center; margin-top:35px;">
            <button class="btn btn-primary" style="padding:1rem 2.8rem;">
                Guardar Cliente
            </button>
        </div>

        <!-- MENSAJE GENERAL DE ERROR -->
        <p id="msg_general"
           style="color:var(--color-error);
                  text-align:center;
                  font-weight:600;
                  margin-top:15px;">
        </p>

    </form>

</div>


{{-- =======================================================================
    VALIDACIONES EN TIEMPO REAL + BLOQUEO DE ENVÍO
======================================================================= --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    // Funciones para errores locales
    function showError(id, msg){
        const el = document.getElementById(id);
        if(el) el.textContent = msg;
    }

    function clearError(id){
        const el = document.getElementById(id);
        if(el) el.textContent = "";
    }

    // ============================================================
    // VALIDACIÓN: NOMBRE
    // ============================================================
    const nombre = document.getElementById("NOMBRE");
    nombre.addEventListener("input", e => {
        const value = e.target.value.trim();

        if(value.length < 3){
            showError("err_nombre", "El nombre debe tener mínimo 3 caracteres.");
        }
        else if(value.length > 150){
            showError("err_nombre", "Máximo permitido: 150 caracteres.");
        }
        else {
            clearError("err_nombre");
        }
    });

    // ============================================================
    // VALIDACIÓN: TELÉFONO
    // ============================================================
    const tel = document.getElementById("TELEFONO");
    tel.addEventListener("input", e => {

        e.target.value = e.target.value.replace(/\D/g, ""); // forzar números
        const digits = e.target.value;

        if(digits.length > 0 && digits.length < 8){
            showError("err_tel", "El teléfono debe tener mínimo 8 dígitos.");
        }
        else if(digits.length > 15){
            showError("err_tel", "Máximo permitido: 15 dígitos.");
        }
        else {
            clearError("err_tel");
        }
    });

    // ============================================================
    // VALIDACIÓN: CORREO
    // ============================================================
    const correo = document.getElementById("CORREO");
    correo.addEventListener("input", e => {
        const value = e.target.value.trim();
        const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);

        if(value.length > 150){
            showError("err_correo", "Máximo permitido: 150 caracteres.");
        }
        else if(value.length > 0 && !valid){
            showError("err_correo", "Ingrese un correo válido.");
        }
        else {
            clearError("err_correo");
        }
    });

    // ============================================================
    // VALIDACIÓN: DIRECCIÓN
    // ============================================================
    const direccion = document.getElementById("DIRECCION");
    direccion.addEventListener("input", e => {
        const value = e.target.value.trim();

        if(value.length > 0 && value.length < 5){
            showError("err_direccion", "La dirección es demasiado corta.");
        }
        else if(value.length > 200){
            showError("err_direccion", "Máximo permitido: 200 caracteres.");
        }
        else {
            clearError("err_direccion");
        }
    });

    // ============================================================
    // BLOQUEO DEL ENVÍO
    // ============================================================
    const form = document.getElementById("formCliente");
    const msgGeneral = document.getElementById("msg_general");

    form.addEventListener("submit", function(e){

        let hayError = false;

        // Revisar errores activos en <small>
        const errores = document.querySelectorAll(".error-text");
        errores.forEach(err => {
            if(err.textContent.trim() !== ""){
                hayError = true;
            }
        });

        // Revisar campo obligatorio
        if(nombre.value.trim() === ""){
            showError("err_nombre", "Este campo es obligatorio.");
            hayError = true;
        }

        // Si hay error, bloquear guardado
        if(hayError){
            e.preventDefault();
            msgGeneral.textContent = "No se puede guardar. Revise los campos marcados.";
            return;
        }

        // Limpia mensaje general si todo bien
        msgGeneral.textContent = "";
    });

});
</script>

@endsection
