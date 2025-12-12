@extends('layouts.app')
@section('titulo','Editar Mobiliario')

@section('contenido')

<div class="card-translucent card-form">

    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('mobiliario.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Editar Mobiliario</h2>

    <form action="{{ route('mobiliario.update', $mobiliario->ID_MOBILIARIO) }}" method="POST" id="formMobiliario">
        @csrf
        @method('PUT')

        {{-- ============================================================
            TIPO
        ============================================================ --}}
        <label>Tipo</label>
        <input type="text"
               name="TIPO"
               id="TIPO"
               class="form-control"
               value="{{ old('TIPO', $mobiliario->TIPO) }}"
               maxlength="100"
               required>

        @error('TIPO')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_tipo"></small>
        @enderror


        {{-- ============================================================
            CANTIDAD
        ============================================================ --}}
        <label>Cantidad Disponible</label>
        <input type="number"
               name="CANTIDAD"
               id="CANTIDAD"
               class="form-control"
               value="{{ old('CANTIDAD', $mobiliario->CANTIDAD) }}"
               min="0"
               max="9999"
               required>

        @error('CANTIDAD')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_cantidad"></small>
        @enderror


        {{-- ============================================================
            PRECIO UNITARIO
        ============================================================ --}}
        <label>Precio Unitario</label>
        <input type="number"
               step="0.01"
               name="PRECIO_UNITARIO"
               id="PRECIO_UNITARIO"
               class="form-control"
               value="{{ old('PRECIO_UNITARIO', $mobiliario->PRECIO_UNITARIO) }}"
               min="0"
               max="999999.99">

        @error('PRECIO_UNITARIO')
            <small class="error-text">{{ $message }}</small>
        @else
            <small class="error-text" id="err_precio"></small>
        @enderror


        {{-- BOTÓN ACTUALIZAR --}}
        <div style="text-align:center; margin-top:35px;">
            <button class="btn btn-primary" style="padding:1rem 2.8rem;">
                Actualizar Mobiliario
            </button>
        </div>

        <p id="msg_general"
           style="color:var(--color-error); text-align:center; margin-top:10px; font-weight:600;">
        </p>

    </form>

</div>



{{-- =====================================================================
   VALIDACIONES + BLOQUEO ENVÍO
===================================================================== --}}
<script>
document.addEventListener("DOMContentLoaded", ()=>{

    function showError(id,msg){ document.getElementById(id).textContent = msg; }
    function clearError(id){ document.getElementById(id).textContent = ""; }

    // TIPO
    const tipo = document.getElementById("TIPO");
    tipo.addEventListener("input", e=>{
        const v = e.target.value.trim();
        if(v.length < 3){ showError("err_tipo","Debe tener mínimo 3 caracteres."); }
        else if(v.length > 100){ showError("err_tipo","Máximo permitido: 100 caracteres."); }
        else{ clearError("err_tipo"); }
    });

    // CANTIDAD
    const cant = document.getElementById("CANTIDAD");
    cant.addEventListener("input", e=>{
        let v = Number(e.target.value);
        if(v < 0){ showError("err_cantidad","No puede ser negativo."); }
        else if(v > 9999){ showError("err_cantidad","Máximo permitido: 9999."); }
        else{ clearError("err_cantidad"); }
    });

    // PRECIO
    const precio = document.getElementById("PRECIO_UNITARIO");
    precio.addEventListener("input", e=>{
        let v = Number(e.target.value);
        if(e.target.value !== "" && (v < 0 || v > 999999.99)){
            showError("err_precio","Ingrese un precio válido.");
        }
        else{ clearError("err_precio"); }
    });

    // Bloqueo envío
    const form = document.getElementById("formMobiliario");
    const msgGeneral = document.getElementById("msg_general");

    form.addEventListener("submit", e=>{
        let hayError = false;

        document.querySelectorAll(".error-text").forEach(err=>{
            if(err.textContent.trim() !== ""){
                hayError = true;
            }
        });

        if(tipo.value.trim() === ""){
            showError("err_tipo","Campo obligatorio.");
            hayError = true;
        }

        if(hayError){
            e.preventDefault();
            msgGeneral.textContent = "No se puede guardar. Revise los campos marcados.";
        }
    });

});
</script>

@endsection
