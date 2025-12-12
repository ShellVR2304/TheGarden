<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('titulo','Panel - The Garden')</title>

    {{-- Estilos externos usados en todo el sistema --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- AlpineJS para manejar los menús --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="layout-bg">

@php
    use App\Models\RolVista;
    use App\Models\Vista;
    use Illuminate\Support\Facades\Auth;

    // Función que valida permisos según el rol del usuario
    function puede($modulo) {
        if (!Auth::check()) return false;
        $rol = Auth::user()->ID_ROL;
        $vista = Vista::where('NOMBRE', $modulo)->first();
        if (!$vista) return false;
        return RolVista::where('rol_id', $rol)
                        ->where('vista_id', $vista->ID_VISTA)
                        ->exists();
    }
@endphp

<div class="layout-container"
     x-data="{
         sidebarExpanded: false,
         isMobile: window.innerWidth < 769,
         openMenu: '{{ 
             Request::routeIs('reservas.*') ? 'reservas' :
             (Request::routeIs('clientes.*') ? 'clientes' :
             (Request::routeIs('mobiliario.*') ? 'mobiliario' :
             (Request::routeIs('usuarios.*') || Request::routeIs('roles.*') ? 'admin' :
             (Request::routeIs('facturas.*') ? 'facturas' :
             (Request::routeIs('reportes.*') ? 'reportes' :
             (Request::routeIs('bitacora_sesiones.*') || Request::routeIs('bitacora_movimientos.*') ? 'bitacoras' : ''
             )))))) }}'
     }"
     x-init="window.addEventListener('resize', () => isMobile = window.innerWidth < 769)">

    {{-- SIDEBAR --}}
    <aside class="sidebar"
           :class="{
                'sidebar-collapsed': !sidebarExpanded && !isMobile,
                'sidebar-open': sidebarExpanded && isMobile
           }"
           @mouseenter="if(!isMobile) sidebarExpanded = true"
           @mouseleave="if(!isMobile) sidebarExpanded = false">

        <div class="sidebar-header">
            <span class="sidebar-logo"><i class="fa-solid fa-leaf"></i></span>
            <span class="sidebar-title-text">The Garden</span>
        </div>

        <nav class="sidebar-nav">

            {{-- Inicio --}}
            <div class="nav-item">
                <a href="{{ route('inicio') }}"
                   class="nav-link {{ Request::routeIs('inicio') ? 'active' : '' }}">
                    <i class="fa-solid fa-house nav-icon"></i>
                    <span class="nav-text">Inicio</span>
                </a>
            </div>

            {{-- Reservas --}}
            @if(puede('reservas'))
            <div class="nav-item">
                <button class="nav-btn {{ Request::routeIs('reservas.*') ? 'active' : '' }}"
                        @click="openMenu = (openMenu === 'reservas' ? '' : 'reservas')">
                    <div style="display:flex;align-items:center;">
                        <i class="fa-solid fa-calendar-check nav-icon"></i>
                        <span class="nav-text">Reservas</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" x-show="sidebarExpanded || isMobile"></i>
                </button>

                <div class="nav-submenu" x-show="openMenu === 'reservas'" x-collapse.duration.300ms>
                    <a href="{{ route('reservas.index') }}" class="nav-link">Gestionar Reservas</a>
                    <a href="{{ route('reservas.create') }}" class="nav-link">Crear Reserva</a>
                </div>
            </div>
            @endif

            {{-- Clientes --}}
            @if(puede('clientes'))
            <div class="nav-item">
                <button class="nav-btn {{ Request::routeIs('clientes.*') ? 'active' : '' }}"
                        @click="openMenu = (openMenu === 'clientes' ? '' : 'clientes')">
                    <div style="display:flex;align-items:center;">
                        <i class="fa-solid fa-users nav-icon"></i>
                        <span class="nav-text">Clientes</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" x-show="sidebarExpanded || isMobile"></i>
                </button>

                <div class="nav-submenu" x-show="openMenu === 'clientes'" x-collapse.duration.300ms>
                    <a href="{{ route('clientes.index') }}" class="nav-link">Gestionar Clientes</a>
                    <a href="{{ route('clientes.create') }}" class="nav-link">Crear Cliente</a>
                </div>
            </div>
            @endif

            {{-- Mobiliario --}}
            @if(puede('mobiliario'))
            <div class="nav-item">
                <button class="nav-btn {{ Request::routeIs('mobiliario.*') ? 'active' : '' }}"
                        @click="openMenu = (openMenu === 'mobiliario' ? '' : 'mobiliario')">
                    <div style="display:flex;align-items:center;">
                        <i class="fa-solid fa-chair nav-icon"></i>
                        <span class="nav-text">Mobiliario</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" x-show="sidebarExpanded || isMobile"></i>
                </button>

                <div class="nav-submenu" x-show="openMenu === 'mobiliario'" x-collapse.duration.300ms>
                    <a href="{{ route('mobiliario.index') }}" class="nav-link">Gestionar Mobiliario</a>
                    <a href="{{ route('mobiliario.create') }}" class="nav-link">Crear Mobiliario</a>
                </div>
            </div>
            @endif

            {{-- Administración (Usuarios y Roles) --}}
            @if(puede('usuarios') || puede('roles'))
            <div class="nav-item">
                <button class="nav-btn {{
                        Request::routeIs('usuarios.*') || Request::routeIs('roles.*') ? 'active' : '' }}"
                        @click="openMenu = (openMenu === 'admin' ? '' : 'admin')">
                    <div style="display:flex;align-items:center;">
                        <i class="fa-solid fa-user-gear nav-icon"></i>
                        <span class="nav-text">Administración</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" x-show="sidebarExpanded || isMobile"></i>
                </button>

                <div class="nav-submenu" x-show="openMenu === 'admin'" x-collapse.duration.300ms>
                    @if(puede('usuarios'))
                    <a href="{{ route('usuarios.index') }}" class="nav-link">Gestionar Usuarios</a>
                    <a href="{{ route('usuarios.create') }}" class="nav-link">Crear Usuario</a>
                    @endif

                    @if(puede('roles'))
                    <a href="{{ route('roles.index') }}" class="nav-link">Roles y Permisos</a>
                    @endif
                </div>
            </div>
            @endif

            {{-- Facturas --}}
            @if(puede('facturas'))
            <div class="nav-item">
                <button class="nav-btn {{ Request::routeIs('facturas.*') ? 'active' : '' }}"
                        @click="openMenu = (openMenu === 'facturas' ? '' : 'facturas')">
                    <div style="display:flex;align-items:center;">
                        <i class="fa-solid fa-file-invoice-dollar nav-icon"></i>
                        <span class="nav-text">Facturas</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" x-show="sidebarExpanded || isMobile"></i>
                </button>

                <div class="nav-submenu" x-show="openMenu === 'facturas'" x-collapse.duration.300ms>
                    <a href="{{ route('facturas.index') }}" class="nav-link">Gestionar Facturas</a>
                    <a href="{{ route('facturas.create') }}" class="nav-link">Crear Factura</a>
                </div>
            </div>
            @endif

            {{-- Reportes --}}
            @if(puede('reportes'))
            <div class="nav-item">
                <button class="nav-btn {{ Request::routeIs('reportes.*') ? 'active' : '' }}"
                        @click="openMenu = (openMenu === 'reportes' ? '' : 'reportes')">
                    <div style="display:flex;align-items:center;">
                        <i class="fa-solid fa-chart-column nav-icon"></i>
                        <span class="nav-text">Reportes</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" x-show="sidebarExpanded || isMobile"></i>
                </button>

                <div class="nav-submenu" 
                     x-show="openMenu === 'reportes'" 
                     x-collapse.duration.300ms>

                    <a href="{{ route('reportes.reservas') }}" class="nav-link">Reporte de Reservas</a>
                    <a href="{{ route('reportes.mobiliario') }}" class="nav-link">Reporte de Mobiliario</a>
                    <a href="{{ route('reportes.facturas') }}" class="nav-link">Reporte de Facturas</a>
                </div>
            </div>
            @endif

            {{-- Bitácoras --}}
            @if(puede('bitacora_sesiones') || puede('bitacora_movimientos'))
            <div class="nav-item">
                <button class="nav-btn"
                        @click="openMenu = (openMenu === 'bitacoras' ? '' : 'bitacoras')">
                    <div style="display:flex;align-items:center;">
                        <i class="fa-solid fa-book nav-icon"></i>
                        <span class="nav-text">Bitácoras</span>
                    </div>
                    <i class="fa-solid fa-chevron-down" x-show="sidebarExpanded || isMobile"></i>
                </button>

                <div class="nav-submenu" x-show="openMenu === 'bitacoras'" x-collapse.duration.300ms>
                    @if(puede('bitacora_sesiones'))
                        <a href="{{ route('bitacora_sesiones.index') }}" class="nav-link">Bitácora Sesiones</a>
                    @endif

                    @if(puede('bitacora_movimientos'))
                        <a href="{{ route('bitacora_movimientos.index') }}" class="nav-link">Bitácora Movimientos</a>
                    @endif
                </div>
            </div>
            @endif

        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('logout') }}" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket nav-icon"></i>
                <span class="nav-text" x-show="sidebarExpanded || isMobile">Cerrar sesión</span>
            </a>
        </div>

    </aside>

    {{-- Panel principal --}}
    <main class="main-panel">
        <div class="topbar">
            <button class="topbar-menu-btn" 
                    @click="sidebarExpanded = !sidebarExpanded" 
                    x-show="isMobile">
                <i class="fa-solid" :class="sidebarExpanded ? 'fa-xmark' : 'fa-bars'"></i>
            </button>

            <div class="topbar-title">@yield('titulo')</div>

            <div class="topbar-user">
                <i class="fa-solid fa-circle-user" style="margin-right:6px;"></i>
                {{ Auth::user()->NOMBRE ?? 'Invitado' }}
            </div>
        </div>

        <div class="main-content">
            @yield('contenido')
        </div>
    </main>

    {{-- ============================================================
                    FOOTER 
================================================================ --}}
<footer class="footer-info">
    TG || THEGARDEN || 1.2 || 01/12/2025 ||
    PROPIETARIO: HERIBERTO RAMÍREZ ||
    DESARROLLADOR: SHELCEA VALVERDE ||
    DESARROLLADO EN PHP
</footer>

</div>


{{-- Scripts globales --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js" defer></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Activo Select2 donde se use
        $('.select2').select2({
            width: '100%',
            placeholder: "Seleccione una opción",
            allowClear: true
        });

        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                const root = document.querySelector('.layout-container').__x.$data;
                if (window.innerWidth < 769) {
                    root.sidebarExpanded = false;
                }
            });
        });
    });
</script>

@stack('scripts')

</body>
</html>
