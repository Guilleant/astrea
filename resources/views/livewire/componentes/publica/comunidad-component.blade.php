<div>
    <header class="relative w-full mb-24 md:mb-36 lg:mb-80 flex flex-col items-center">
        <img class="aspect-video object-cover min-h-dvh w-full -z-20"
            src="{{ asset('img/comunidad/header-comunidad.webp') }}" alt="salón de una casa con una mesa y varias sillas">

        <div class="absolute bottom-1/3 flex flex-col items-start gap-y-2 mx-32 animate-header-text">
            <h1 class="text-4xl lg:text-6xl font-bold lg:my-4 text-white flex-wrap"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">Explora nuestras comunidades Dreamco
            </h1>
            <p class="mb-4 text-xl lg:text-2xl font-medium text-white/90 flex-wrap"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                La mejor manera de convivir con otras personas</p>
        </div>
    </header>

    <section class="flex flex-col-reverse md:flex-row items-center gap-8 lg:gap-8 mb-24 mx-8 md:mb-56 lg:mx-32 ">
        <img src="{{ asset('img/comunidad/comunidades-virtuales.webp') }}"
            class="w-full aspect-square max-w-96 rounded-md animate-fadeInUp" />
        <div class="animate-fadeInDown">
            <h2 class="text-2xl lg:text-4xl font-bold dark:text-white text-center md:text-left mb-4">Unete a una
                comunidad Dreamco</h1>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>

                <x-button link="#" class="mt-1 btn-primary btn-sm text-xs sm:text-sm">Descubrir
                    comunidad</x-button>
        </div>
    </section>

    <section class="flex flex-col md:flex-row items-center gap-8 lg:gap-8 mb-24 mx-8 md:mb-56 lg:mx-32 ">
        <div class="animate-fadeInUp">
            <h2 class="text-2xl lg:text-4xl font-bold dark:text-white text-center md:text-left mb-4">Coliving con los
                mejores servicios</h1>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>

                <x-button link="#" class="mt-1 btn-primary btn-sm text-xs sm:text-sm">Ver servicios</x-button>
        </div>
        <img src="{{ asset('img/comunidad/servicios.webp') }}"
            class="w-full aspect-square max-w-96 rounded-md animate-fadeInOpacity" />
    </section>

    <section class="flex flex-col-reverse md:flex-row items-center gap-8 lg:gap-8 mb-24 mx-8 md:mb-56 lg:mx-32 ">
        <img src="{{ asset('img/comunidad/teletrabajo.avif') }}"
            class="w-full aspect-square max-w-96 rounded-md animate-fadeInScale" />
        <div class="animate-fadeInDown">
            <h2 class="text-2xl lg:text-4xl font-bold dark:text-white text-center md:text-left mb-4">Teletrabajo en
                coliving</h1>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>

                <x-button link="#" class="mt-1 btn-primary btn-sm text-xs sm:text-sm">Ver colivings</x-button>
        </div>
    </section>
</div>

@assets
    <!-- Animaciones usando el viewport y el scroll (animation-timeline) -->
    <style>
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

        .animate-header-text {
            animation: fadeInUp 1.6s ease-in-out;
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
