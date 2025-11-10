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

    <style>
        /* Estilos para tema claro */
        .mi-icono-svg {
            stroke: #000000;
            /* Contorno negro para tema claro */
        }

        /* Estilos para tema oscuro */
        @media (prefers-color-scheme: dark) {
            .mi-icono-svg {
                stroke: #ffffff;
                /* Contorno blanco para tema oscuro */
            }
        }
    </style>

    @stack('miscss')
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
        <x-slot:sidebar drawer="main-drawer" class="bg-base-100 lg:bg-inherit">

            {{-- BRAND --}}
            <x-app-brand class="p-5 pt-3" />

            {{-- MENU --}}
            <x-menu activate-by-route class="w-full">
                {{-- User --}}
                @if ($user = auth()->user())
                    {{-- <x-menu-separator /> --}}
                    <x-list-item :item="$user" value="name" sub-value="email" no-separator no-hover
                        class="-mx-2 !-my-2 rounded">
                        <x-slot:actions>
                            <x-button icon="o-power" class="btn-circle btn-ghost btn-xs" tooltip-left="logoff"
                                no-wire-navigate link="/logout" />
                        </x-slot:actions>
                    </x-list-item>
                    <x-menu-separator />
                @endif

                <li>
                    <a href="{{ route('inicio') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-100">
                        <x-icon name="o-home" class="w-5 h-5" />
                        <span>Inicio</span>
                    </a>
                </li>

                @hasanyrole('Super|Administrador')
                    <x-menu-item title="Dashboard" icon="o-sparkles" link="{{ route('dashboard') }}" />

                    <x-menu-sub title="Usuarios" icon="o-user-group">
                        <x-menu-item title="Roles" icon="o-user" link="{{ route('roles') }}" />
                        <x-menu-item title="Usuarios" icon="o-user" link="{{ route('users') }}" />
                    </x-menu-sub>
                @endhasanyrole

                <x-menu-sub title="Básicos" icon="o-cog">
                    @hasanyrole('Administrador|Super')
                        <x-menu-item title="Tipo de Valores" icon="o-rectangle-stack" link="{{ route('tipovalores') }}" />
                        <x-menu-item title="Valores" icon="o-rectangle-stack" link="{{ route('valores') }}" />
                        <x-menu-item title="Estados" icon="o-rectangle-stack" link="{{ route('estados') }}" />
                        <x-menu-item title="Entidades" icon="o-rectangle-stack" link="{{ route('entidades') }}" />
                        <x-menu-item title="Dependencias" icon="o-rectangle-stack" link="{{ route('dependencias') }}" />
                    @endhasanyrole
                </x-menu-sub>

                <x-menu-sub title="Procesos" icon="o-clipboard-document-list">
                    @hasanyrole('Administrador|Super|Juridica|Dependencia')
                        <x-menu-item title="Abogados" icon="o-pencil-square" link="{{ route('abogados') }}" />
                        <x-menu-item title="Demandantes" icon="o-pencil-square" link="{{ route('demandantes') }}" />
                    @endhasanyrole
                    @hasanyrole('Administrador|Super|Juridica|Dependencia|Abogado')
                        <x-menu-item title="Procesos" icon="o-chat-bubble-left-right" link="{{ route('procesos') }}" />
                    @endhasanyrole
                </x-menu-sub>
            </x-menu>
        </x-slot:sidebar>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            <div class="flex">
                <div class="flex-1">
                    {{ $slot }}
                </div>
                <div class="flex-none">
                    <livewire:megaphone />
                </div>

            </div>
        </x-slot:content>
    </x-main>

    {{--  TOAST area --}}
    <x-toast />

    @livewire('wire-elements-modal')
    @livewireScripts
    {{-- <script src="{{ asset('vendor/livewire/livewire.min.js') }}" data-csrf="{{ csrf_token() }}"
        data-navigate-once="true"></script> --}}

    @stack('js')

    <a id="pdfLink" href="" target="_blank" style="display:none;"></a>
    <script>
        document.addEventListener("livewire:initialized", () => {
            Livewire.on('open-pdf', (payload) => {
                let link = document.getElementById('pdfLink');
                let fileUrl = payload.url; // 👈 más claro
                link.setAttribute('href', fileUrl);
                // console.log("atributo href:", link.getAttribute('href'));
                link.click();
            });
        });

        // window.addEventListener('open-pdf', event => {
        //     window.open(event.detail.url, '_blank');
        // });
    </script>

    <template id="custom-bell-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#94FF99" viewBox="0 0 24 24" stroke-width="1.5" stroke="black"
            class="w-8 h-8">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>

    </template>

    @verbatim
        <script>
            function replaceMegaphoneIcon() {
                const megaphone = document.querySelector('.megaphone button');
                const megaphone1 = document.querySelector('.megaphone');

                if (megaphone && !megaphone.dataset.replaced) {
                    const originalIcon = megaphone.querySelector('svg');
                    const newIconTemplate = document.getElementById('custom-bell-icon');

                    if (originalIcon && newIconTemplate) {
                        // Clonar el nuevo ícono desde el template
                        const newIcon = newIconTemplate.content.cloneNode(true).firstElementChild;

                        // Mantener las clases de tamaño del original
                        newIcon.classList.add(...originalIcon.classList);
                        newIcon.classList.remove('fill-black');

                        // Reemplazar
                        originalIcon.replaceWith(newIcon);

                        // Marcar como reemplazado para evitar loop
                        megaphone.dataset.replaced = "true";

                        // Tomar el primer div dentro de .megaphone
                        const firstDiv = megaphone1.querySelector("div");

                        if (firstDiv) {
                            firstDiv.className = "relative w-6 h-6"; // reemplaza las clases
                        }

                    }
                }
            }

            // Observer para detectar cuando se agrega el botón
            if (typeof observer === "undefined") {
                let observer = new MutationObserver(replaceMegaphoneIcon);
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            }

            // Ejecutar también al cargar la página
            document.addEventListener("DOMContentLoaded", replaceMegaphoneIcon);
        </script>
    @endverbatim

</body>

</html>
