@extends('layouts.app')
@section('titulo','Editar Cliente')

@section('contenido')

<div class="card-translucent card-form">

    <!-- Botón volver -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Editar Cliente</h2>

    <form action="{{ route('clientes.update', $cliente->ID_CLIENTE) }}" method="POST" id="formCliente">
        @csrf
        @method('PUT')

        {{-- ============================================================
            NOMBRE
        ============================================================ --}}
        <label>Nombre Completo</label>
        <input type="text"
               name="NOMBRE"
               id="NOMBRE"
               class="form-control"
               value="{{ old('NOMBRE', $cliente->NOMBRE) }}"
               maxlength="150"
               required>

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
               class="form-control"
               value="{{ old('TELEFONO', $cliente->TELEFONO) }}"
               maxlength="15">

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
               class="form-control"
               value="{{ old('CORREO', $cliente->CORREO) }}"
               maxlength="180">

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
               class="form-control"
               value="{{ old('DIRECCION', $cliente->DIRECCION) }}"
               maxlength="250">

        @error('DIRECCION')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_direccion"></small>
        @enderror


        {{-- ============================================================
            BOTÓN GUARDAR
        ============================================================ --}}
        <div style="text-align:center; margin-top:35px;">
            <button class="btn btn-primary" style="padding:1rem 2.8rem;">
                Actualizar Cliente
            </button>
        </div>

        <!-- Error general al intentar enviar -->
        <p id="msg_general"
           style="color:var(--color-error); 
                  text-align:center;
                  font-weight:600;
                  margin-top:15px;">
        </p>

    </form>

</div>




{{-- ====================================================================
   VALIDACIONES EN TIEMPO REAL + BLOQUEO DE ENVÍO (MISMO QUE CREATE)
==================================================================== --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    function showError(id, msg){
        const el = document.getElementById(id);
        if(el) el.textContent = msg;
    }

    function clearError(id){
        const el = document.getElementById(id);
        if(el) el.textContent = "";
    }

    // ============================================================
    // VALIDAR NOMBRE
    // ============================================================
    document.getElementById("NOMBRE").addEventListener("input", e => {
        const v = e.target.value.trim();
        
        if (v.length < 3) {
            showError("err_nombre", "El nombre debe tener mínimo 3 caracteres.");
        } 
        else if (v.length > 150) {
            showError("err_nombre", "Máximo permitido: 150 caracteres.");
        } 
        else {
            clearError("err_nombre");
        }
    });


    // ============================================================
    // VALIDAR TELÉFONO
    // ============================================================
    document.getElementById("TELEFONO").addEventListener("input", e => {

        e.target.value = e.target.value.replace(/\D/g, "");

        const v = e.target.value;

        if (v.length > 0 && v.length < 8) {
            showError("err_tel", "El teléfono debe tener al menos 8 dígitos.");
        } 
        else if (v.length > 15) {
            showError("err_tel", "Máximo: 15 dígitos.");
        } 
        else {
            clearError("err_tel");
        }
    });


    // ============================================================
    // VALIDAR CORREO
    // ============================================================
    document.getElementById("CORREO").addEventListener("input", e => {
        const email = e.target.value;
        const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        if (email.length > 0 && !valid) {
            showError("err_correo", "Ingrese un correo válido.");
        } 
        else if (email.length > 180) {
            showError("err_correo", "Máximo permitido: 180 caracteres.");
        } 
        else {
            clearError("err_correo");
        }
    });


    // ============================================================
    // VALIDAR DIRECCIÓN
    // ============================================================
    document.getElementById("DIRECCION").addEventListener("input", e => {
        const v = e.target.value.trim();

        if (v.length > 0 && v.length < 5) {
            showError("err_direccion", "La dirección es demasiado corta.");
        } 
        else if (v.length > 250) {
            showError("err_direccion", "Máximo permitido: 250 caracteres.");
        } 
        else {
            clearError("err_direccion");
        }
    });


    // ============================================================
    // BLOQUEAR ENVÍO SI HAY ERRORES
    // ============================================================
    const form = document.getElementById("formCliente");
    const msgGeneral = document.getElementById("msg_general");

    form.addEventListener("submit", function(e){

        let hayError = false;

        // Verificar errores activos
        document.querySelectorAll(".error-text").forEach(err => {
            if(err.textContent.trim() !== ""){
                hayError = true;
            }
        });

        // Nombre obligatorio
        if(document.getElementById("NOMBRE").value.trim() === ""){
            showError("err_nombre", "Este campo es obligatorio.");
            hayError = true;
        }

        // Si hay error → evitar guardado
        if(hayError){
            e.preventDefault();
            msgGeneral.textContent = "No se puede guardar. Revise los campos marcados.";
            return;
        }

        msgGeneral.textContent = "";
    });

});
</script>

@endsection
