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
                <x-button label="Inicio" icon="o-home" link="{{ route('inicio') }}" class="btn-ghost btn-sm hidden md:flex" />
            </x-slot:brand>


            {{-- Right side actions --}}
            <x-slot:actions class="hidden md:block">
                <x-button label="Nosotros" icon="o-bell" link="#" class="btn-ghost btn-sm" />
                <x-button label="Comunidad" icon="o-user-group" link="#" class="btn-ghost btn-sm" />

                <x-dropdown label="Servicios" class="btn-ghost btn-sm" right>
                    <x-menu-item title="Buy to rent" />
                    <x-menu-item title="Buy to sell" />
                    <x-menu-item title="Rent to rent" />
                    <x-menu-item title="Remodel to rent" />
                </x-dropdown>

                <x-dropdown label="Opciones de sesión" class="btn-outline">
                    <x-menu-item title="Registrarse" icon="o-user-plus" link="#" />
                    <x-menu-item title="Iniciar sesión" icon="o-user-circle" link="#" />

                    <x-menu-separator />

                    <x-menu-item title="Administración" icon="o-chart-pie" link="#" />
                </x-dropdown>
            </x-slot:actions>
        </x-nav>
    </header>

    <x-main class="flex flex-col items-center" with-nav full-width>
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit lg:hidden">

            {{-- BRAND --}}
            <x-button label="Inicio" icon="o-home" link="{{ route('inicio') }}" class="btn-ghost btn-sm mt-2 ml-3" />

            {{-- MENU --}}
            <x-menu activate-by-route>
                <x-menu-item label="Nosotros" icon="o-bell" link="#" />
                <x-menu-item label="Comunidad" icon="o-user-group" link="#" />

                <x-menu-sub title="Servicios" icon="o-chat-bubble-left-right">
                    <x-menu-item title="Buy to rent" />
                    <x-menu-item title="Buy to sell" />
                    <x-menu-item title="Rent to rent" />
                    <x-menu-item title="Remodel to rent" />
                </x-menu-sub>

                <x-menu-sub title="Opciones de sesión" icon="o-cog-6-tooth">
                    <x-menu-item title="Registrarse" icon="o-user-plus" link="#" />
                    <x-menu-item title="Iniciar sesión" icon="o-user-circle" link="#" />

                    <x-menu-separator />

                    <x-menu-item title="Administración" icon="o-chart-pie" link="#" />
                </x-menu-sub>
            </x-menu>
        </x-slot:sidebar>

        <x-slot:content>
            {{ $slot }}
        </x-slot:content>

    </x-main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainDrawer = document.getElementsByClassName('drawer-content')[0];
            mainDrawer.classList.remove('p-5');
            mainDrawer.classList.remove('lg:px-10');
            mainDrawer.classList.remove('lg:py-5');
        });
    </script>
</body>

</html>
