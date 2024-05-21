<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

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

                <a href="{{ route('inicio') }}" class="btn-ghost btn-sm flex gap-1 items-center rounded-md">
                    <x-icon name="o-home" />
                    <span>Inicio</span></a>

            </x-slot:brand>


            {{-- Right side actions --}}
            <x-slot:actions class="hidden md:block">
                <a href="{{ route('nosotros') }}" class="py-1 btn-ghost btn-sm items-center rounded-md">
                    <x-icon name="o-bell" class="-mt-1" />
                    <span>Nosotros</span>
                </a>
                <a href="{{ route('comunidad') }}" class="py-1 btn-ghost btn-sm items-center rounded-md">
                    <x-icon name="o-user-group" class="-mt-1" />
                    <span>Comunidad</span>
                </a>

                <x-dropdown label="Servicios" class="btn-ghost btn-sm flex flex-col gap-1 items-center rounded-md">
                    <div class="flex flex-col w-full gap-y-1">
                        <a href="{{ route('servicio', ['id' => 1]) }}" class="btn-ghost btn-sm rounded-md">Buy to rent</a>
                        <a href="{{ route('servicio', ['id' => 2]) }}" class="btn-ghost btn-sm rounded-md">Buy to sell</a>
                        <a href="{{ route('servicio', ['id' => 3]) }}" class="btn-ghost btn-sm rounded-md">Rent to rent</a>
                        <a href="{{ route('servicio', ['id' => 4]) }}" class="btn-ghost btn-sm rounded-md">Remodel to rent</a>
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
    </header>

    <x-main class="flex flex-col items-center" with-nav full-width>
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit lg:hidden">

            {{-- BRAND --}}
            <a href="{{ route('inicio') }}" class="btn-ghost btn-sm flex gap-1 items-center rounded-md mt-2 ml-3">
                <x-icon name="o-home" />
                <span>Inicio</span></a>

            {{-- MENU --}}
            <x-menu activate-by-route>
                {{-- <x-menu-item label="Nosotros" icon="o-bell" link="{{ route('nosotros') }}" /> --}}
                {{-- <x-menu-item label="Comunidad" icon="o-user-group" link="#" /> --}}
                <a href="{{ route('nosotros') }}" class="py-1 btn-ghost btn-sm items-center rounded-md">
                    <x-icon name="o-bell" class="-mt-1" />
                    <span>Nosotros</span>
                </a>
                <a href="{{ route('comunidad') }}" class="py-1 btn-ghost btn-sm items-center rounded-md">
                    <x-icon name="o-user-group" class="-mt-1" />
                    <span>Comunidad</span>
                </a>

                <x-menu-sub title="Servicios" icon="o-chat-bubble-left-right">
                    <div class="flex flex-col w-full gap-y-1">
                        <a href="{{ route('servicio', ['id' => 1]) }}" class="btn-ghost btn-sm rounded-md">Buy to rent</a>
                        <a href="{{ route('servicio', ['id' => 2]) }}" class="btn-ghost btn-sm rounded-md">Buy to sell</a>
                        <a href="{{ route('servicio', ['id' => 3]) }}" class="btn-ghost btn-sm rounded-md">Rent to rent</a>
                        <a href="{{ route('servicio', ['id' => 4]) }}" class="btn-ghost btn-sm rounded-md">Remodel to rent</a>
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

    @livewireScripts

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mainDrawer = document.getElementsByClassName('drawer-content')[0];
            mainDrawer.classList.remove('p-5');
            mainDrawer.classList.remove('lg:px-10');
            mainDrawer.classList.remove('lg:py-5');
        });
    </script>
</body>

</html>
