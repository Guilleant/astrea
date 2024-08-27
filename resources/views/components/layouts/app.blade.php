<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- EasyMDE --}}
    <link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
    <script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>

    {{-- TinyMCE --}}
    <script src="https://cdn.tiny.cloud/1/hpvyxk6z0j9660ho971v45jg1x9l6zlre26ixpo12uxh2xkq/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>

    {{-- @livewireStyles --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans antialiased bg-base-200/50 dark:bg-base-200">

    {{-- NAVBAR mobile only --}}
    <x-nav sticky class="lg:hidden">
        <x-slot:brand>
            <x-app-brand />
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden mr-3">
                <x-icon name="o-bars-3" class="cursor-pointer" />
            </label>
        </x-slot:actions>
    </x-nav>

    {{-- MAIN --}}
    <x-main full-width>
        {{-- SIDEBAR --}}
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit">

            {{-- BRAND --}}
            <x-app-brand class="p-5 pt-3" />

            {{-- MENU --}}
            <x-menu activate-by-route>

                {{-- User --}}
                @if ($user = auth()->user())
                    <x-menu-separator />

                    <x-list-item :item="$user" value="name" sub-value="email" no-separator no-hover
                        class="-mx-2 !-my-2 rounded">
                        <x-slot:actions>
                            <x-button icon="o-power" class="btn-circle btn-ghost btn-xs" tooltip-left="logoff"
                                no-wire-navigate link="/logout" />
                        </x-slot:actions>
                    </x-list-item>

                    <x-menu-separator />
                @endif

                <x-menu-item title="Inicio" icon="o-home" link="{{ route('inicio') }}" />

                @hasrole('Pautar|Arrendatario')
                    <x-menu-item title="Mi cuenta" icon="o-user" link="{{ route('propietario-arrendatario') }}" />
                @endhasrole

                @hasrole('Administrador')
                    <x-menu-item title="Dashboard" icon="o-sparkles" link="{{ route('dashboard') }}" />

                    <x-menu-sub title="Usuarios" icon="o-user-group">
                        {{-- <x-menu-item title="Roles" icon="o-square-3-stack-3d" link="{{ route('roles') }}" /> --}}
                        <x-menu-item title="Usuarios" icon="o-user" link="{{ route('users') }}" />
                        <x-menu-item title="Manejar cuentas" icon="o-user"
                            link="{{ route('propietario-arrendatario') }}" />
                    </x-menu-sub>

                    <x-menu-sub title="Básicos" icon="o-cog">
                        <x-menu-item title="Caracteristicas" icon="o-rectangle-stack"
                            link="{{ route('caracteristicas') }}" />
                        <x-menu-item title="Servicios" icon="o-calculator" link="{{ route('servicios') }}" />
                        <x-menu-item title="Grupos" icon="o-rectangle-group" link="{{ route('grupos') }}" />
                        <x-menu-item title="Categorias Inmuebles" icon="o-bookmark" link="{{ route('categorias') }}" />
                        <x-menu-item title="Tipo Valoraciones" icon="o-star" link="{{ route('tipovaloraciones') }}" />
                        <x-menu-item title="Tipo Movilidad" icon="o-map-pin" link="{{ route('tipomovilidad') }}" />
                        <x-menu-item title="Planes" icon="o-megaphone" link="{{ route('planes') }}" />
                        <x-menu-item title="Contratos" icon="o-document-text" link="{{ route('contratos') }}" />
                        <x-menu-sub title="Gestión Bancaria" icon="o-credit-card">
                            <x-menu-item title="Listado de Bancos" icon="o-credit-card" link="{{ route('bancos') }}" />
                            <x-menu-item title="Cuentas Bancarias" icon="o-credit-card"
                                link="{{ route('cuentaspropietarios') }}" />
                        </x-menu-sub>
                        <x-menu-item title="Ciudades" icon="o-building-office-2" link="{{ route('ciudadesimagen') }}" />
                        <x-menu-item title="Documentos" icon="o-document-text" link="{{ route('documentos') }}" />
                        {{-- <x-menu-item title="Preferencias" icon="o-adjustments-horizontal"
                        link="{{ route('preferencias') }}" /> --}}
                    </x-menu-sub>
                @endhasrole
                @hasanyrole('Administrador|Pautar')
                    <x-menu-sub title="Inmuebles" icon="o-building-office">
                        <x-menu-item title="Inmuebles" icon="o-building-office" link="{{ route('inmuebles') }}" />
                        <x-menu-sub title="Habitaciones" icon="o-building-office-2">
                            <x-menu-item title="Habitaciones" icon="o-building-office-2"
                                link="{{ route('habitaciones') }}" />
                            <x-menu-item title="Reseñas" icon="o-star" link="{{ route('resenas') }}" />
                            @hasrole('Administrador')
                                <x-menu-item title="Valoraciones" icon="o-presentation-chart-line"
                                    link="{{ route('valoraciones') }}" />
                            @endhasrole
                            <x-menu-item title="Pautas" icon="o-building-office-2" link="{{ route('mispautas') }}" />
                        </x-menu-sub>
                    </x-menu-sub>
                @endhasanyrole
                @hasrole('Arrendatario')
                    <x-menu-item title="Reseñas" icon="o-star" link="{{ route('resenas') }}" />
                @endhasrole
                @hasrole('Pautar')
                    <x-menu-item title="Cuentas bancarias" icon="o-credit-card"
                        link="{{ route('cuentaspropietarios') }}" />
                @endhasrole
            </x-menu>
        </x-slot:sidebar>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-main>

    {{--  TOAST area --}}
    <x-toast />

    @livewire('wire-elements-modal')
    @livewireScripts
    {{-- <script src="{{ asset('vendor/livewire/livewire.min.js') }}" data-csrf="{{ csrf_token() }}"
        data-navigate-once="true"></script> --}}
</body>

</html>
