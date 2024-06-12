<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
<<<<<<< HEAD
    
=======

    <!-- Css para animaciones y transiciones -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

>>>>>>> f6d2b0d073cd8dae63e545edc103c4f3bedd9c13
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Floatbite -->
    
       {{-- 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" /> --}}
</head>

<<<<<<< HEAD
<body class="antialiased">
     <header>
        <x-nav sticky full-width>

            <x-slot:brand>
                {{-- Drawer toggle for "main-drawer" --}}
                <label for="main-drawer" class="lg:hidden mr-3">
                    <x-icon name="o-bars-3" class="cursor-pointer" />
                </label>

                {{-- Brand --}}
                {{-- <x-button label="Inicio" icon="o-home" link="{{ route('inicio') }}"
                    class="btn-ghost btn-sm hidden md:flex" /> --}}

                <a href="#" class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                    <x-icon name="o-home" />
                    <span>Inicio</span></a>

            </x-slot:brand>


            {{-- Right side actions --}}
            <x-slot:actions class="hidden md:block">
                <a href="#" class="py-1 btn-ghost btn-sm items-center rounded-md">
                    <x-icon name="o-bell" class="-mt-1" />
                    <span>Nosotros</span>
                </a>
                <a href="#" class="py-1 btn-ghost btn-sm items-center rounded-md">
                    <x-icon name="o-user-group" class="-mt-1" />
                    <span>Comunidad</span>
                </a>

                <x-dropdown label="Servicios" class="btn-ghost btn-sm flex flex-col gap-1 items-center rounded-md">
                    <div class="flex flex-col w-full gap-y-1">
                        <a href="#" class="btn-ghost btn-sm rounded-md">Buy to rent</a>
                        <a href="#" class="btn-ghost btn-sm rounded-md">Buy to sell</a>
                        <a href="#" class="btn-ghost btn-sm rounded-md">Rent to rent</a>
                        <a href="#" class="btn-ghost btn-sm rounded-md">Remodel to rent</a>
                    </div>
                </x-dropdown>

                <x-dropdown label="Opciones de sesión" class="btn-outline">
                    <a title="Registrarse" icon="o-user-plus" link="#"
                        class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                        <x-icon name="o-user-plus" />
                        <span>Registrase</span>
                    </a>

                    <a title="Iniciar sesión" icon="o-user-circle" link="#"
                        class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                        <x-icon name="o-user-circle" />
                        <span>Iniciar sesión</span>
                    </a>

                    <x-menu-separator />

                    <a title="Administración" icon="o-chart-pie" link="#"
                        class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                        <x-icon name="o-chart-pie" />
                        <span>Administración</span>
                    </a>
                </x-dropdown>
            </x-slot:actions>
        </x-nav>
=======
<body class="antialiased bg-white/90">
    <header class="mb-16">
        <nav class="bg-white border-gray-200 fixed top-0 right-0 left-0 z-50">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-3 md:px-14">
                <a href="{{ route('inicio') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="{{ asset('img/logo-bluely.avif') }}" class="h-12" alt="Logo de Bluely" />
                </a>
                <button data-collapse-toggle="navbar-dropdown" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-[#1ec1b1] rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1ec1b1]"
                    aria-controls="navbar-dropdown" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 1h15M1 7h15M1 13h15" />
                    </svg>
                </button>
                <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
                    <ul
                        class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white">
                        <li>
                            <a href="{{ route('nosotros') }}"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent"
                                aria-current="page">Nosotros</a>
                        </li>
                        <li>
                            <a href="{{ asset('comunidad') }}"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Comunidad</a>
                        </li>
                        <li>
                            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbarServices"
                                class="flex items-center justify-between w-full py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:border-0 md:w-auto">Servicios
                                <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 10 6">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 4 4 4-4" />
                                </svg>
                            </button>
                            <div id="dropdownNavbarServices"
                                class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                                <ul class="py-2 text-sm text-[#1EC1B1]" aria-labelledby="dropdownLargeButton">
                                    <li>
                                        <a href="{{ route('servicio', ['id' => 1]) }}"
                                            class="block px-4 py-2 hover:bg-gray-100">Buy to rent</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('servicio', ['id' => 2]) }}"
                                            class="block px-4 py-2 hover:bg-gray-100">Buy to sell</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('servicio', ['id' => 3]) }}"
                                            class="block px-4 py-2 hover:bg-gray-100">Rent to rent</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('servicio', ['id' => 4]) }}"
                                            class="block px-4 py-2 hover:bg-gray-100">Remodel to rent</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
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
                                <ul class="py-2 text-sm text-[#1EC1B1]" aria-labelledby="dropdownLargeButton">
                                    <li>
                                        <a href="{{ route('register', ['space' => 'interno', 'type' => 'interno']) }}"
                                            class="block px-4 py-2 hover:bg-gray-100">Registrarse</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('login') }}"
                                            class="block px-4 py-2 hover:bg-gray-100">Iniciar sesión</a>
                                    </li>
                                </ul>
                                <div class="py-1">
                                    <a href="/"
                                        class="block px-4 py-2 text-sm text-[#1EC1B1] hover:bg-gray-100">Administrador</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
>>>>>>> f6d2b0d073cd8dae63e545edc103c4f3bedd9c13
    </header>

    <main class="flex flex-col items-center" full-width>
        {{ $slot }}
    </main>

<<<<<<< HEAD
        {{-- BRAND --}}
        <a href="#" class="btn-ghost btn-sm flex gap-1 items-center rounded-md mt-2 ml-3">
            <x-icon name="o-home" />
            <span>Inicio</span></a>

        {{-- MENU --}}
        <x-menu activate-by-route>
            {{-- <x-menu-item label="Nosotros" icon="o-bell" link="{{ route('nosotros') }}" /> --}}
            {{-- <x-menu-item label="Comunidad" icon="o-user-group" link="#" /> --}}
            <a href="#" class="py-1 btn-ghost btn-sm items-center rounded-md">
                <x-icon name="o-bell" class="-mt-1" />
                <span>Nosotros</span>
            </a>
            <a href="#" class="py-1 btn-ghost btn-sm items-center rounded-md">
                <x-icon name="o-user-group" class="-mt-1" />
                <span>Comunidad</span>
            </a>

            <x-menu-sub title="Servicios" icon="o-chat-bubble-left-right">
                <div class="flex flex-col w-full gap-y-1">
                    <a href="#" class="btn-ghost btn-sm rounded-md">Buy to rent</a>
                    <a href="#" class="btn-ghost btn-sm rounded-md">Buy to sell</a>
                    <a href="#" class="btn-ghost btn-sm rounded-md">Rent to rent</a>
                    <a href="#" class="btn-ghost btn-sm rounded-md">Remodel to rent</a>
                </div>
            </x-menu-sub>

            <x-menu-sub title="Opciones de sesión" icon="o-cog-6-tooth">
                <a title="Registrarse" icon="o-user-plus" link="#"
                    class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                    <x-icon name="o-user-plus" />
                    <span>Registrase</span>
                </a>

                <a title="Iniciar sesión" icon="o-user-circle" link="#"
                    class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                    <x-icon name="o-user-circle" />
                    <span>Iniciar sesión</span>
                </a>

                <x-menu-separator />

                <a title="Administración" icon="o-chart-pie" link="#"
                    class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                    <x-icon name="o-chart-pie" />
                    <span>Administración</span>
                </a>
            </x-menu-sub>
        </x-menu>
    </x-slot:sidebar>
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>

    </x-main>
   {{--  @livewireScripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mainDrawer = document.getElementsByClassName('drawer-content')[0];
            mainDrawer.classList.remove('p-5');
            mainDrawer.classList.remove('lg:px-10');
            mainDrawer.classList.remove('lg:py-5');
        });
    </script>
=======
    @livewireScripts
>>>>>>> f6d2b0d073cd8dae63e545edc103c4f3bedd9c13
</body>
<x-toast />
</html>
