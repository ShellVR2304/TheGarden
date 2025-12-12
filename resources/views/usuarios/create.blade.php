@extends('layouts.app')
@section('titulo','Crear Usuario')

@section('contenido')

<div class="card-translucent card-form">

    <!-- Botón Volver -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    <h2>Crear Usuario</h2>

    <form action="{{ route('usuarios.store') }}" method="POST" id="formUsuario">
        @csrf


        {{-- ============================================================
            USUARIO
        ============================================================ --}}
        <label>Usuario</label>
        <input type="text"
               name="USUARIO"
               id="USUARIO"
               class="form-control"
               value="{{ old('USUARIO') }}"
               maxlength="50"
               required>

        @error('USUARIO')
            <small class="error-text">{{ $message }}</small>
        @else
            <small id="err_usuario" class="error-text"></small>
        @enderror



        {{-- ============================================================
            NOMBRE COMPLETO
        ============================================================ --}}
        <label>Nombre Completo</label>
        <input type="text"
               name="NOMBRE"
               id="NOMBRE"
               class="form-control"
               value="{{ old('NOMBRE') }}"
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
        <label>Correo Electrónico</label>
        <input type="email"
               name="EMAIL"
               id="EMAIL"
               value="{{ old('EMAIL') }}"
               maxlength="150"
               class="form-control"
               required>

        @error('EMAIL')
            <small class="error-text">{{ $message }}</small>
        @else
            <small id="err_email" class="error-text"></small>
        @enderror



        {{-- ============================================================
            CONTRASEÑA
        ============================================================ --}}
        <label>Contraseña</label>
        <div class="password-wrapper">
            <input type="password"
                   name="password"
                   id="password"
                   class="form-control"
                   required>
            <i class="fa-solid fa-eye toggle-pass" data-target="password"></i>
        </div>

        @error('password')
            <small class="error-text">{{ $message }}</small>
        @else
            <small id="err_pass" class="error-text"></small>
        @enderror



        {{-- ============================================================
            CONFIRMAR CONTRASEÑA
        ============================================================ --}}
        <label>Confirmar Contraseña</label>
        <div class="password-wrapper">
            <input type="password"
                   name="password_confirmation"
                   id="password_confirm"
                   class="form-control"
                   required>
            <i class="fa-solid fa-eye toggle-pass" data-target="password_confirm"></i>
        </div>

        <small id="err_pass_confirm" class="error-text"></small>



        {{-- ============================================================
            ROL
        ============================================================ --}}
        <label>Rol Asignado</label>
        <select name="ID_ROL" id="rol_id" class="form-control" required>
            @foreach($roles as $rol)
                <option value="{{ $rol->ID_ROL }}">{{ $rol->NOMBRE }}</option>
            @endforeach
        </select>



        {{-- BOTÓN --}}
        <div style="text-align:center; margin-top:35px;">
            <button type="submit" class="btn btn-primary" style="padding:1rem 2.8rem;">
                Crear Usuario
            </button>
        </div>

        <p id="msg_general"
           style="color:var(--color-error); text-align:center; margin-top:10px; font-weight:600;">
        </p>

    </form>

</div>


{{-- ======================================================================
   VALIDACIONES JS EN TIEMPO REAL + BLOQUEO DE ENVÍO
====================================================================== --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    function showError(id,msg){
        document.getElementById(id).textContent = msg;
    }
    function clearError(id){
        document.getElementById(id).textContent = "";
    }

    // -------------------------------
    // VALIDAR USUARIO
    // -------------------------------
    USUARIO.addEventListener("input", e=>{
        let v = e.target.value.trim();
        if(v.length < 3){
            showError("err_usuario","Debe tener mínimo 3 caracteres.");
        } else { clearError("err_usuario"); }
    });

    // VALIDAR NOMBRE
    NOMBRE.addEventListener("input", e=>{
        let v = e.target.value.trim();
        if(v.length < 3){
            showError("err_nombre","Debe tener mínimo 3 caracteres.");
        } else { clearError("err_nombre"); }
    });

    // VALIDAR EMAIL
    EMAIL.addEventListener("input", e=>{
        let v = e.target.value.trim();
        let reg = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if(v !== "" && !reg.test(v)){
            showError("err_email","Correo inválido.");
        } else { clearError("err_email"); }
    });

    // VALIDACIÓN DE CONTRASEÑA Y CONFIRMACIÓN
    password.addEventListener("input", ()=>{
        if(password.value.length < 6){
            showError("err_pass","Mínimo 6 caracteres.");
        } else { clearError("err_pass"); }

        if(password_confirm.value !== "" && password_confirm.value !== password.value){
            showError("err_pass_confirm","Las contraseñas no coinciden.");
        } else { clearError("err_pass_confirm"); }
    });

    password_confirm.addEventListener("input", ()=>{
        if(password_confirm.value !== password.value){
            showError("err_pass_confirm","Las contraseñas no coinciden.");
        } else { clearError("err_pass_confirm"); }
    });


    // -------------------------------
    // MOSTRAR / OCULTAR CONTRASEÑA
    // -------------------------------
    document.querySelectorAll(".toggle-pass").forEach(icon=>{
        icon.addEventListener("click", ()=>{

            const target = icon.getAttribute("data-target");
            const input = document.getElementById(target);

            if(input.type === "password"){
                input.type = "text";
                icon.classList.add("fa-eye-slash");
                icon.classList.remove("fa-eye");
            } else {
                input.type = "password";
                icon.classList.add("fa-eye");
                icon.classList.remove("fa-eye-slash");
            }

        });
    });


    // -------------------------------
    // BLOQUEAR ENVÍO SI HAY ERRORES
    // -------------------------------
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
