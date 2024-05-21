<div>
    <header class="relative w-full">
        <img class="aspect-video object-cover min-h-dvh w-full -z-20" src="{{ asset($servicio['ruta_imagen']) }}"
            alt="salón de una casa con una mesa y varias sillas">

        <div
            class="absolute inset-0 mt-4 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20 overflow-hidden">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold my-4 text-white/80 max-w-80"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">{{ $servicio['nombre'] }}
                </h1>
                <p class="text-sm md:text-xl font-medium text-white/90 max-w-[620px]"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                    {{ $servicio['descripcion'] }}
                </p>
            </div>
        </div>
    </header>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 my-20 lg:my-48">
        <h2 class="text-xl md:text-4xl text-blue dark:text-white text-center mt-12 mb-4 font-bold animate-fadeInUp">
            ¿Por qué contratar el servicio de {{ $servicio['nombre'] }} de dreamco?
        </h2>
        <p class="text-sm md:text-2xl opacity-80 dark:text-white/80 font-base mb-4 animate-fadeInUp">
            Descubre todo lo que Dreamco ofrece atraves de su servicio de {{ $servicio['nombre'] }}.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-16 mt-8">
            <div class="flex flex-col items-center max-w-80 gap-4 animate-fadeInUp">
                <h3 class="text-lg md:text-xl font-bold dark:text-white flex items-center gap-x-2"><x-icon
                        name="o-shopping-bag" class="w-6 h-6" /><span>Inversión sin preocupaciones</span></h3>
                <p class="text-sm md:text-base dark:text-white opacity-80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia labore nihil possimus mollitia
                    perspiciatis, voluptas sint sit dolorum fugit aspernatur aliquid, itaque voluptatem.
                </p>
                <p class="text-sm md:text-base dark:text-white opacity-80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit, ea voluptatem labore asperiores
                    ipsa nam enim placeat repellat libero dolor!
                </p>
            </div>

            <div class="flex flex-col items-center max-w-80 gap-4 animate-fadeInUp">
                <h3 class="text-lg md:text-xl font-bold dark:text-white flex items-center gap-x-2"><x-icon
                        name="o-currency-dollar" class="w-6 h-6" /><span>Maximización de ganancias</span></h3>
                <p class="text-sm md:text-base dark:text-white opacity-80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia labore nihil possimus mollitia
                    perspiciatis, voluptas sint sit dolorum fugit aspernatur aliquid, itaque voluptatem.
                </p>
                <p class="text-sm md:text-base dark:text-white opacity-80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit, ea voluptatem labore asperiores
                    ipsa nam enim placeat repellat libero dolor!
                </p>
            </div>
            <div class="flex flex-col items-center max-w-80 gap-4 animate-fadeInUp">
                <h3 class="text-lg md:text-xl font-bold dark:text-white flex items-center gap-x-2"><x-icon
                        name="o-chat-bubble-left-right" class="w-6 h-6" /><span>Asesoramiento profesional</span></h3>
                <p class="text-sm md:text-base dark:text-white opacity-80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia labore nihil possimus mollitia
                    perspiciatis, voluptas sint sit dolorum fugit aspernatur aliquid, itaque voluptatem.
                </p>
                <p class="text-sm md:text-base dark:text-white opacity-80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit, ea voluptatem labore asperiores
                    ipsa nam enim placeat repellat libero dolor!
                </p>
            </div>
    </section>

    <section class="border border-x-0 border-y-gray-500 cursor-pointer">

        <!-- Calendly link widget begin -->
        <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
        <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
        <a href=""
            onclick="Calendly.initPopupWidget({url: 'https://calendly.com/jhobahego23/30min'});return false;"
            class="w-full flex items-center justify-between py-12 px-3 lg:px-32">
            <div>
                <h3 class="text-left text-lg md:text-xl font-bold dark:text-white">Agendar una llamada</h3>
                <p class="text-sm md:text-base dark:text-white opacity-80">Agenda una llamada para ser atendido por
                    nuestro equipo especializado</p>
            </div>
            <div class="bg-green-500 rounded-full p-6 lg:p-8"><x-icon name="o-phone-arrow-up-right"
                    class="text-white w-8 lg:w-12 h-8 lg:h-12" /></div>
        </a>
        <!-- Calendly link widget end -->

    </section>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 my-20 lg:my-48">
        <h2 class="text-xl md:text-4xl text-blue dark:text-white text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Contactanos para mas información
        </h2>

        <x-form wire:submit.prevent="contactar"
            class="flex flex-col items-center gap-y-4 w-full max-w-[450px] border dark:border-white/80 pt-4 pb-6 px-8 rounded-xl animate-fadeInUp">
            <x-errors title="Ha habido un error" description="Error al contactar con nosotros, intentelo mas tarde!"
                icon="o-face-frown" />

            <x-input label="Nombre:" class="py-2 px-4 rounded-md w-full" wire:model="form.nombre" />

            <x-input label="Correo:" class="py-2 px-4 rounded-md w-full" wire:model="form.correo" />

            <x-input label="Teléfono" class="py-2 px-4 rounded-md w-full" wire:model="form.telefono" />

            <x-textarea label="Mensaje" placeholder="Me gustaria contratar sus serv..." rows="3"
                hint="Mandanos un mensaje con la inquietud" wire:model="form.mensaje" />

            <x-button type="submit" class="btn-primary">Contactar</x-button>
        </x-form>
    </section>

</div>

@head

@assets
    <!-- Animaciones usando el viewport y el scroll (animation-timeline) -->
    <style>
        /* Animar elemento para que salga desde la izquierda hacia la derecha con una opacidad de 1 a 0 */
        @keyframes fadeInLeft {
            0% {
                opacity: 0;
                transform: translateX(-110px);
            }

            50% {
                opacity: 0.5;
                transform: translateX(-50px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-header-text {
            animation: fadeInLeft 1.6s ease-in-out;
        }

        /* Animar elemento de abajo hacia arriba con la opacidad de 0 a 1 */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(110px);
            }

            50% {
                opacity: 0.5;
                transform: translateY(50px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInUp {
            animation: fadeInUp linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }

        @keyframes fadeInDown {
            0% {
                opacity: 0;
                transform: translateY(-110px);
            }

            50% {
                opacity: 0.5;
                transform: translateY(-50px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInDown {
            animation: fadeInDown linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }

        /* Animar la opacidad y el scale */
        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.4);
            }

            50% {
                opacity: 0.5;
                transform: scale(0.7);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeInScale {
            animation: fadeInScale linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }

        /* Animar la opacidad con el scroll */
        @keyframes fadeInOpacity {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        .animate-fadeInOpacity {
            animation: fadeInOpacity linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }
    </style>
@endassets
