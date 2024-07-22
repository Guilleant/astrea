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

<body class="antialiased bg-white/90">
    <header>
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
                            <a href="{{ route('servicio') }}"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Servicios</a>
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
                                @if (!Auth::user())
                                    <ul class="py-2 text-sm text-[#1EC1B1]" aria-labelledby="dropdownLargeButton">

                                        <li>
                                            <a href="{{ route('register', ['space' => 'Externo', 'type' => 'Pautar']) }}"
                                                class="block px-4 py-2 hover:bg-gray-100">Registrarse para pautar</a>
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
        <header class="relative w-full mb-4 lg:mb-4">
            <img class="aspect-video object-cover max-h-[480px] w-full sm:rounded-br-[40px] md:rounded-br-[90px] lg:rounded-br-[180px]"
                src="{{ asset('storage/' . str_replace('public/', '', $habitacion->galeria[0]->rutafoto)) }}"
                alt="salón de una casa con una mesa y varias sillas">

            <div
                class="absolute bottom-1/2 lg:bottom-1/3 lg:left-32 flex flex-col w-full items-center gap-y-2 animate-header-text">
                <h1 class="text-4xl lg:text-6xl font-bold lg:my-4 text-white/80"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9)">Arrendar esta habitación
                </h1>
                <p class="text-sm md:text-2xl text-white/80 font-base mb-12  animate-fadeInScale">
                    {{ substr($habitacion->descripcion, 0, 50) }}...
                </p>

            </div>
        </header>
        <section
            class="mt-4 flex flex-col items-center px-3 pb-16 md:px-20 lg:px-32  bg-[#1ec1b1] rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">
            <h2 class="text-xl md:text-4xl text-white text-center mt-12 mb-4 font-bold animate-fadeInScale">
                Detalles de la habitación
            </h2>

            <p class="text-sm md:text-2xl text-white font-base mb-4  animate-fadeInScale">
                {{ $habitacion->descripcion }}
            </p>
            <div class="md:w-full p-4 flex justify-between">
                <p class=" mb-2 flex ">
                    <img class="w-4 h-4  mr-1 mt-1 " src="{{ asset('icons/item-white.svg') }}" alt="item-bluely">
                    <span class="text-white"> <strong>Dirección: </strong> {{ $habitacion->inmueble->direccion }}</span>
                </p>
                @foreach ($caracteristicas as $caracteriristica)
                    @foreach ($habitacion->caracteristicas as $item)
                        @if ($caracteriristica->id == $item->caracteristica_id)
                            <div class=" mb-2 flex">
                                <img class="w-4 h-4  mr-1 mt-1" src="{{ asset('icons/item-white.svg') }}" alt="item-bluely">
                                <span class="text-white"> <strong>{{ $caracteriristica->nombre }}: </strong>
                                    {{ $item->descripcion }}</span>
                            </div>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </section>
        <section class="mt-16 flex flex-col items-center px-3 pb-16 md:px-20 lg:px-32 mb-32 lg:mb-32 ">

            <h2 class="text-xl md:text-4xl text-[#4e4e4e] text-center  mb-4 font-bold animate-fadeInScale">
                Vista previa del contrato
            </h2>
            <div class="text-sm md:w-full lg:w-[60%] shadow rounded-[10px]">
                <iframe class="w-full shadow rounded-[10px] mx-auto"
                    src="{{ route('generarContrato', ['id' => $id]) }}" height="650px"></iframe>
            </div>
            <div class=" mt-8 bg-[#1ec1b1] text-white py-1 px-4 rounded-md">
                <button>Estoy de acuerdo, arrendar habitación</button>
            </div>
        </section>


    </main>

    @livewireScripts
</body>
<x-toast />

</html>
