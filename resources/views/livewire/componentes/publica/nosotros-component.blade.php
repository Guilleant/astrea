<div>
    <header class="relative w-full mb-80 flex flex-col items-center">
        <img class="aspect-video object-cover min-h-dvh w-full -z-20"
            src="{{ asset('img/nosotros/header-nosotros.avif') }}" alt="salón de una casa con una mesa y varias sillas">

        <div class="absolute bottom-1/2 lg:bottom-1/3 lg:left-32 flex flex-col items-start gap-y-2 animate-header-text">
            <h1 class="text-4xl lg:text-6xl font-bold lg:my-4 text-white/80 max-w-80"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">¿Qué es Dreamco?
            </h1>
            <p class="mb-4 text-lg lg:text-xl font-medium text-white/90"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                Conoce mas acerca de este sueño</p>
        </div>

        <x-card
            class="absolute -bottom-20 lg:right-32 w-[90%] max-w-[400px] min-h-80 z-20 bg-green-500/90 p-12 flex flex-col justify-center items-center animate-fadeInUp">
            <h2 class="text-base md:text-xl font-bold text-white mb-4">Dreamco innovación y calidad en coliving
            </h2>

            <p class="text-xs md:text-sm text-white font-normal opacity-80 mb-2">Lorem ipsum dolor sit amet
                consectetur
                adipisicing elit. Dolorum autem, assumenda minima nulla obcaecati, qui doloribus dolor quasi doloremque
                ab similique placeat consequatur nobis fugiat. Ad consectetur ex quis perferendis molestiae. Illo?</p>

            <p class="text-xs md:text-sm text-white font-normal opacity-80 mb-2">Lorem ipsum dolor sit amet
                consectetur
                adipisicing elit. Impedit nostrum quae perspiciatis sint deleniti dignissimos recusandae est asperiores,
                officia labore natus maiores necessitatibus voluptatibus quidem in, enim dolore illo aliquid eveniet.
            </p>
        </x-card>

    </header>

    <section class="flex flex-col md:flex-row items-center gap-16 lg:gap-8 mb-20 mx-6 md:mb-56 lg:mx-32">
        <img src="{{ asset('img/nosotros/innovacion-coliving.webp') }}"
            class="overflow-hidden w-[90%] max-w-[450px] md:min-h-[450px] rounded-md animate-fadeInLeft" />
        <div class="animate-fadeInUp">
            <h2 class="text-2xl lg:text-4xl font-bold dark:text-white text-center md:text-left mb-4">Innovación en
                coliving</h1>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>
        </div>
    </section>

    <section class="flex flex-col md:flex-row items-center gap-16 lg:gap-8 mb-20 mx-6 md:mb-56 lg:mx-32">
        <div class="md:max-w-[400px] animate-fadeInDown">
            <h2 class="text-2xl lg:text-4xl font-bold dark:text-white text-center md:text-left mb-4">Mejoramiento de tus
                procesos
                laborales atraves de una participación en comunidad</h1>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>
        </div>
        <img src="{{ asset('img/nosotros/mejor-labor.webp') }}"
            class="aspect-video overflow-hidden w-[90%] rounded-md animate-fadeInRight" />
    </section>

    <section class="flex flex-col md:flex-row items-center gap-16 lg:gap-8 mb-20 mx-6 md:mb-56 lg:mx-32">
        <img src="{{ asset('img/nosotros/ingenieros-espacios.avif') }}"
            class="aspect-square overflow-hidden w-[90%] max-w-[600px] rounded-md animate-fadeInLeft" />
        <div class="animate-fadeInScale">
            <h2 class="text-2xl lg:text-4xl font-bold dark:text-white text-center md:text-left mb-4">Calidad y
                compromiso en la
                adecuación de nuestros espacios</h1>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>
        </div>
    </section>

    <section class="flex flex-col items-center gap-12 mb-20 lg:mb-56">
        <h2 class="text-xl md:text-4xl dark:text-white text-center font-bold animate-fadeInLeft">Contrata
            con
            nuestros
            servicios Dreamco
        </h2>

        <!--Carrusel de banner de servicios-->
        <div class="animate-fadeInUp w-full">
            <x-carrusel :carruselOptions="$carruselServicios" maxWidthClass="max-w-full" roundedClass="rounded-0" lazyLoad="lazy" />
        </div>
    </section>

    <section class="flex flex-col items-center gap-16 mb-20 lg:mb-56 lg:mx-32">
        <h2 class="text-xl md:text-4xl dark:text-white text-center font-bold animate-fadeInLeft">¿Qué dicen
            nuestros
            clientes?
        </h2>

        <!--Grid de testimonios-->
        <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-10 justify-items-center animate-fadeInUp">
            <div class="flex items-center flex-col gap-y-4 p-4 bg-green-600/90 w-[90%] max-w-80 min-h-80 rounded-md">
                <header class="flex items-start self-start gap-x-8 mb-2">
                    <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                        class="w-12 h-12 rounded-full object-cover" />
                    <h3 class="text-white font-bold text-xl md:text-2xl">Cliente 1</h3>
                </header>
                <p class="text-white/80 text-sm md:text-base font-normal">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                <span class="self-start">5.0 ⭐</span>
            </div>

            <div class="flex items-center flex-col gap-y-4 p-4 bg-green-600/90 w-[90%] max-w-80 min-h-80 rounded-md">
                <header class="flex items-start self-start gap-x-8 mb-2">
                    <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                        class="w-12 h-12 rounded-full object-cover" />
                    <h3 class="text-white text-xl md:text-2xl font-bold">Cliente 2</h3>
                </header>
                <p class="text-white/80 text-sm md:text-base font-normal">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                <span class="self-start">4.5 ⭐</span>
            </div>

            <div class="flex items-center flex-col gap-y-4 p-4 bg-green-600/90 w-[90%] max-w-80 min-h-80 rounded-md">
                <header class="flex items-start self-start gap-x-8 mb-2">
                    <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                        class="w-12 h-12 rounded-full object-cover" />
                    <h3 class="text-white text-xl md:text-2xl font-bold">Cliente 3</h3>
                </header>
                <p class="text-white/80 text-sm md:text-base font-normal">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                <span class="self-start">4.8 ⭐</span>
            </div>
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

        .animate-header-card {
            animation: fadeInRight linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }

        .animate-fadeInUp {
            animation: fadeInUp linear both;
            animation-timeline: view();
            animation-range: entry 20% cover 40%;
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
            animation-range: entry 20% cover 40%;
        }

        /* Animar elemento para que salga desde la izquierda hacia la derecha con opacity 0 a opacidad 1 */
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

        .animate-fadeInLeft {
            animation: fadeInLeft linear both;
            animation-timeline: view();
            animation-range: entry 20% cover 40%;
        }

        /* Animar elemento para que salga desde la derecha hacia la izquierda con opacity 0 a opacidad 1 */
        @keyframes fadeInRight {
            0% {
                opacity: 0;
                transform: translateX(110px);
            }

            50% {
                opacity: 0.5;
                transform: translateX(50px);
            }

            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fadeInRight {
            animation: fadeInRight linear both;
            animation-timeline: view();
            animation-range: entry 20% cover 40%;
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
            animation-range: entry 20% cover 40%;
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
            animation-range: entry 20% cover 40%;
        }
    </style>
@endassets
