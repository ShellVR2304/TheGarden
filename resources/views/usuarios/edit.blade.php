@extends('layouts.app')
@section('titulo','Editar Usuario')

@section('contenido')

<div class="card-translucent card-form">

    <!-- Botón volver -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Editar Usuario</h2>

    <form action="{{ route('usuarios.update', $usuario->ID_USUARIO) }}" method="POST" id="formUsuario">
        @csrf
        @method('PUT')


        {{-- ============================================================
           USUARIO
        ============================================================ --}}
        <label>Usuario</label>
        <input
            type="text"
            name="USUARIO"
            id="USUARIO"
            class="form-control"
            value="{{ old('USUARIO', $usuario->USUARIO) }}"
            maxlength="50"
            required>

        @error('USUARIO')
            <small class="error-text">{{ $message }}</small>
        @else
            <small id="err_usuario" class="error-text"></small>
        @enderror



        {{-- ============================================================
           NOMBRE
        ============================================================ --}}
        <label>Nombre Completo</label>
        <input
            type="text"
            name="NOMBRE"
            id="NOMBRE"
            class="form-control"
            value="{{ old('NOMBRE', $usuario->NOMBRE) }}"
            maxlength="150"
            required>

        @error('NOMBRE')
            <small class="error-text">{{ $message }}</small>
        @else
            <small id="err_nombre" class="error-text"></small>
        @enderror



        {{-- ============================================================
           EMAIL
        ============================================================ --}}
        <label>Email</label>
        <input
            type="email"
            name="EMAIL"
            id="EMAIL"
            class="form-control"
            value="{{ old('EMAIL', $usuario->EMAIL) }}"
            maxlength="150">

        @error('EMAIL')
            <small class="error-text">{{ $message }}</small>
        @else
            <small id="err_email" class="error-text"></small>
        @enderror



        {{-- ============================================================
           CONTRASEÑA
        ============================================================ --}}
        <label>Contraseña (obligatoria para actualizar)</label>
        <input
            type="password"
            name="password"
            id="password"
            class="form-control"
            required>

        @error('password')
            <small class="error-text">{{ $message }}</small>
        @else
            <small id="err_pass" class="error-text"></small>
        @enderror



        {{-- ============================================================
           CONFIRMAR CONTRASEÑA
        ============================================================ --}}
        <label>Confirmar Contraseña</label>
        <input
            type="password"
            name="password_confirmation"
            id="password_confirm"
            class="form-control"
            required>

        <small id="err_pass_confirm" class="error-text"></small>



        {{-- ============================================================
           ROL
        ============================================================ --}}
        <label>Rol</label>
        <select name="ID_ROL" id="rol_id" class="form-control">
            @foreach($roles as $rol)
                <option value="{{ $rol->ID_ROL }}"
                    {{ $usuario->ID_ROL == $rol->ID_ROL ? 'selected' : '' }}>
                    {{ $rol->NOMBRE }}
                </option>
            @endforeach
        </select>


        {{-- BOTÓN --}}
        <div style="text-align:center; margin-top:35px;">
            <button class="btn btn-primary" style="padding:1rem 2.8rem;">
                Actualizar Usuario
            </button>
        </div>


        <p id="msg_general"
           style="color:var(--color-error); font-weight:600; text-align:center; margin-top:10px;">
        </p>

    </form>

</div>



{{-- ============================================================
   VALIDACIONES JS
============================================================ --}}
<script>
document.addEventListener("DOMContentLoaded",()=>{

    function showError(id,msg){ document.getElementById(id).textContent = msg; }
    function clearError(id){ document.getElementById(id).textContent = ""; }


    /* ===========================
       VALIDAR USUARIO
    =========================== */
    USUARIO.addEventListener("input", e=>{
        let v = e.target.value.trim();
        if(v.length < 3){
            showError("err_usuario","Debe tener al menos 3 caracteres.");
        } else { clearError("err_usuario"); }
    });


    /* ===========================
       VALIDAR NOMBRE
    =========================== */
    NOMBRE.addEventListener("input", e=>{
        let v = e.target.value.trim();
        if(v.length < 3){
            showError("err_nombre","Debe tener mínimo 3 caracteres.");
        } else { clearError("err_nombre"); }
    });


    /* ===========================
       VALIDAR EMAIL
    =========================== */
    EMAIL.addEventListener("input", e=>{
        let v = e.target.value;
        let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(v !== "" && !regex.test(v)){
            showError("err_email","Correo inválido.");
        } else { clearError("err_email"); }
    });


    /* ===========================
       VALIDAR CONTRASEÑA
    =========================== */
    password.addEventListener("input", ()=>{

        if(password.value.length < 6){
            showError("err_pass","La contraseña debe tener mínimo 6 caracteres.");
        } else { clearError("err_pass"); }

        if(password_confirm.value !== "" && password_confirm.value !== password.value){
            showError("err_pass_confirm","Las contraseñas no coinciden.");
        } else { clearError("err_pass_confirm"); }
    });


    /* ===========================
       VALIDAR CONFIRMAR CONTRASEÑA
    =========================== */
    password_confirm.addEventListener("input", ()=>{
        if(password_confirm.value !== password.value){
            showError("err_pass_confirm","Las contraseñas no coinciden.");
        } else { clearError("err_pass_confirm"); }
    });


    /* ===========================
       BLOQUEAR ENVÍO
    =========================== */
    const form = document.getElementById("formUsuario");
    const msg = document.getElementById("msg_general");

    form.addEventListener("submit", e=>{
        let hayError = false;

        document.querySelectorAll(".error-text").forEach(err=>{
            if(err.textContent.trim() !== ""){
                hayError = true;
            }
        });

        if(hayError){
            e.preventDefault();
            msg.textContent = "No se puede guardar. Revise los campos marcados.";
        } else {
            msg.textContent = "";
        }
    });

});
</script>

@endsection
