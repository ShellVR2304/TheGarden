<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingreso – The Garden</title>

    <!-- Fuente Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS general -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">

    <style>
        /* Animación suave */
        .login-box {
            opacity: 0;
            transform: translateY(25px);
            animation: fadeInUp .8s ease-out forwards;
            width: 100%;
            max-width: 420px;
        }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Wrapper para el ojo */
       /* .password-wrapper {
            position: relative;
            width: 100%;
        }*/

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-lime-pop);
            opacity: .85;
            cursor: pointer;
            transition: .2s ease;
        }

        .toggle-password:hover {
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }

        /* Estilo error */
        .input-error {
            border-color: var(--color-error) !important;
            box-shadow: 0 0 8px rgba(255, 85, 85, .45) !important;
        }

        .error-text {
            font-size: .85rem;
            margin-top: -10px;
            margin-bottom: 12px;
            color: var(--color-error);
            display: none;
        }

        /* =======================
           RESPONSIVE LOGIN
        ======================= */
        @media (max-width: 480px) {

            /* Reducir padding interno */
            .login-box {
                padding: 1.8rem !important;
                border-radius: 1rem !important;
                max-width: 92%;
            }

            .login-title {
                font-size: 1.7rem !important;
                margin-bottom: 1.8rem !important;
            }

            label {
                font-size: .9rem;
            }

            .form-control {
                padding: .9rem 1.2rem !important;
                font-size: .95rem !important;
            }

            .toggle-password {
                right: 12px;
            }

            .btn-primary {
                padding: .9rem !important;
                font-size: 1rem !important;
                width: 100%;
            }
        }
    </style>

</head>

<body class="layout-bg">

    <div class="login-container">

        <div class="login-box content-box">

            <h2 class="login-title">Iniciar Sesión</h2>

            {{-- ERROR GLOBAL --}}
            @if($errors->any())
                <p class="login-error">{{ $errors->first() }}</p>
            @endif

            <form id="formLogin" method="POST" action="{{ route('login.procesar') }}">
                @csrf

                {{-- ===========================
                     USUARIO
                ============================ --}}
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" class="form-control" value="{{ old('usuario') }}" required>
                <span id="errorUsuario" class="error-text">El usuario es obligatorio.</span>

                {{-- ===========================
                     CONTRASEÑA
                ============================ --}}
                <label for="passwordInput">Contraseña</label>

                <div class="password-wrapper">
                    <input type="password" id="passwordInput" name="contraseña" class="form-control" required>
                    <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
                </div>

                <span id="errorPassword" class="error-text">La contraseña es obligatoria.</span>

                {{-- BOTÓN SUBMIT --}}
                <button type="submit" class="btn btn-primary" style="width:100%; margin-top:18px;">
                    Ingresar
                </button>
            </form>

        </div>

    </div>


    <!-- Mostrar / Ocultar Contraseña -->
    <script>
       /* document.getElementById("togglePassword").addEventListener("click", function () {
            const input = document.getElementById("passwordInput");
            const isPass = input.type === "password";

            input.type = isPass ? "text" : "password";
            this.classList.toggle("fa-eye");
            this.classList.toggle("fa-eye-slash");
        });*/
    </script>

    <!-- Validación en tiempo real -->
    <script>
        const usuario = document.getElementById("usuario");
        const password = document.getElementById("passwordInput");

        const errorUsuario = document.getElementById("errorUsuario");
        const errorPassword = document.getElementById("errorPassword");

        function validarCampo(campo, errorSpan) {
            if (campo.value.trim() === "") {
                campo.classList.add("input-error");
                errorSpan.style.display = "block";
            } else {
                campo.classList.remove("input-error");
                errorSpan.style.display = "none";
            }
        }

        usuario.addEventListener("input", () => validarCampo(usuario, errorUsuario));
        password.addEventListener("input", () => validarCampo(password, errorPassword));

        document.getElementById("formLogin").addEventListener("submit", function (e) {
            validarCampo(usuario, errorUsuario);
            validarCampo(password, errorPassword);

            if (usuario.value.trim() === "" || password.value.trim() === "") {
                e.preventDefault();
            }
        });
    </script>

</body>
</html>
