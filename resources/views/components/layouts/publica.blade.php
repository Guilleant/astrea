<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Css para animaciones y transiciones -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-200">
    <header>
        <nav class="bg-white border-gray-200 fixed top-0 right-0 left-0 z-50">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-3 md:px-8">
                <a href="{{ route('inicio') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="{{ asset('img/logo-bluely.avif') }}" class="h-12" alt="Logo de Bluely" />
                </a>
                <button data-collapse-toggle="navbar-dropdown" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-[#1ec1b1] rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1ec1b1]"
                    aria-controls="navbar-dropdown" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 1h15M1 7h15M1 13h15" />
                    </svg>
                </button>
                <div class="hidden w-full lg:block lg:w-auto" id="navbar-dropdown">
                    <ul
                        class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-2 md:border-0 md:bg-white">
                        <li>
                            {{-- <a href="{{ route('nosotros') }}"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent"
                                aria-current="page">Nosotros</a> --}}
                        </li>
                        <li>
                            {{-- <a href="{{ asset('comunidad') }}"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Comunidad</a> --}}
                        </li>
                        <li>
                            {{-- <a href="{{ route('servicio') }}"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Servicios</a> --}}
                        </li>

                        <li>
                            {{-- <a href="{{ route('showplanes') }}"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Planes</a> --}}
                        </li>

                        @if (Auth::user())
                            @hasanyrole('Administrador|Pautar')
                                <li>
                                    {{-- <a href="{{ route('inmuebles') }}"
                                        class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Inmuebles</a> --}}
                                </li>
                            @endhasanyrole
                        @endif

                        <li>
                            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbarSession"
                                class="flex items-center justify-between w-full py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:border-0 md:w-auto">Opciones
                                de sesión
                                <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 10 6">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 4 4 4-4" />
                                </svg>
                            </button>
                            <div id="dropdownNavbarSession"
                                class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                                @if (!Auth::user())
                                    <ul class="py-2 text-sm text-[#1EC1B1]" aria-labelledby="dropdownLargeButton">
                                        {{-- <li>
                                            <a href="{{ route('register', ['space' => 'Externo', 'type' => 'Arrendatario']) }}"
                                                class="block px-4 py-2 hover:bg-gray-100">Registrarse para arrendar</a>
                                        </li> --}}
                                        <li>
                                            <a href="{{ route('registrar', ['space' => 'Externo', 'type' => 'Pautar']) }}"
                                                class="block px-4 py-2 hover:bg-gray-100">Registrarse para pautar</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('registrar', ['space' => 'Externo', 'type' => 'Arrendatario']) }}"
                                                class="block px-4 py-2 hover:bg-gray-100">Registrarse como
                                                Arrendatario</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('login') }}"
                                                class="block px-4 py-2 hover:bg-gray-100">Iniciar
                                                sesión</a>
                                        </li>
                                    </ul>
                                @else
                                    <ul class="py-2 text-sm text-[#1EC1B1]" aria-labelledby="dropdownLargeButton">
                                        <li>
                                            <div class="flex">
                                                <div class="grow">
                                                    {{ Auth::user()->name }}
                                                </div>
                                                <div class="flex-none">
                                                    <x-button icon="o-power" class="btn-circle btn-ghost btn-xs"
                                                        tooltip-left="logoff" no-wire-navigate link="/logout" />
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            @hasrole('Administrador')
                                                {{-- <a href="{{ route('propietario-arrendatario') }}"
                                                    class="block px-4 py-2 hover:bg-gray-100">
                                                    Manejar cuentas
                                                </a> --}}
                                            @endhasrole
                                            @hasanyrole('Arrendatario|Pautar')
                                                {{-- <a href="{{ route('propietario-arrendatario') }}"
                                                    class="block px-4 py-2 hover:bg-gray-100">Mi cuenta</a>

                                                <a href="{{ route('mis-habitaciones') }}"
                                                    class="block px-4 py-2 hover:bg-gray-100">Mis habitaciones</a> --}}
                                            @endhasanyrole
                                        </li>
                                    </ul>
                                @endif
                            </div>
                        </li>
                        <li class="mt-2">
                            <x-theme-toggle />
                        </li>
                    </ul>

                </div>

            </div>
        </nav>
    </header>

    <main class="min-h-[100vh]">

        {{ $slot }}

    </main>

    {{-- @livewireScripts --}}
</body>
<x-toast />

</html>
