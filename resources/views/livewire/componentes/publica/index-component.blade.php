<div>
    <header class="relative w-full">
        <img class="aspect-video object-cover min-h-dvh w-full -z-20" src="{{ asset('img/header-index.avif') }}"
            alt="salón de una casa con una mesa y varias sillas">

        <div
            class="absolute inset-0 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold my-4 text-white/80 max-w-80"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">¡Esto es dreamco!
                </h1>
                <p class="text-sm md:text-xl font-medium text-white/90" style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                    Dreamco redefine el vivir en una
                    comunidad productiva</p>
            </div>

            <div class="animate-header-carrusel w-full max-w-[400px] -z-0">
                <x-carrusel :carruselOptions="$carruselServicios" maxWidthClass="max-w-[400px]" roundedClass="rounded-lg" lazyLoad="" />
            </div>
        </div>
    </header>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-32">
        <h2 class="text-xl md:text-4xl text-blue dark:text-white text-center mt-12 mb-4 font-bold animate-fadeInLeft">
            Conoce nuestras
            ubicaciones
        </h2>
        <p class="text-sm md:text-2xl opacity-80 dark:text-white/80 font-base mb-4 animate-fadeInLeft">Descubre todos
            los espacios y
            experiencias
            unicas
            que te ofrece dreamco en todo el territorio colombiano</p>

        <div class="animate-fadeInUp w-full">
            <x-carrusel :carruselOptions="$carruselCiudades" maxWidthClass="max-w-full" roundedClass="rounded-lg" lazyLoad="lazy" />
        </div>
    </section>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48">
        <h2 class="text-xl md:text-4xl dark:text-white text-center mt-12 mb-4 font-bold animate-fadeInRight">Nuestros
            mejores
            espacios
        </h2>
        <p class="text-sm md:text-2xl opacity-80 dark:text-white/80 font-base mb-8 animate-fadeInRight">Descubre
            nuestros colivings
            mejor
            valorados
            por
            nuestros clientes, rankeados usando sistema de valoración</p>

        <!--Grid de espacios-->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
            <div class="relative w-[90%] max-w-80 animate-fadeInOpacity">
                <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                    class="min-h-80 rounded-md object-cover" />
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <h3 class="text-white
                text-xl md:text-2xl font-bold">Espacio 1</h3>
                </div>
            </div>
            <div class="relative w-[90%] max-w-80 animate-fadeInOpacity">
                <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                    class="min-h-80 rounded-md object-cover" />
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <h3 class="text-white
                text-xl md:text-2xl font-bold">Espacio 2</h3>
                </div>
            </div>
            <div class="relative w-[90%] max-w-80 animate-fadeInOpacity">
                <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                    class="min-h-80 rounded-md object-cover" />
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <h3 class="text-white
                text-xl md:text-2xl font-bold">Espacio 3</h3>
                </div>
            </div>
            <div class="relative w-[90%] max-w-80 animate-fadeInOpacity">
                <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                    class="min-h-80 rounded-md object-cover" />
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <h3 class="text-white
                text-xl md:text-2xl font-bold">Espacio 4</h3>
                </div>
            </div>
            <div class="relative w-[90%] max-w-80 animate-fadeInOpacity">
                <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                    class="min-h-80 rounded-md object-cover" />
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <h3 class="text-white
                text-xl md:text-2xl font-bold">Espacio 5</h3>
                </div>
            </div>
            <div class="relative w-[90%] max-w-80 animate-fadeInOpacity">
                <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.jpg"
                    class="min-h-80 rounded-md object-cover" />
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <h3 class="text-white
                text-xl md:text-2xl font-bold">Espacio 6</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-col items-center mb-20 lg:mb-48">
        <h2 class="text-xl md:text-4xl dark:text-white text-center mt-12 mb-8 font-bold animate-fadeInLeft">Contrata
            con
            nuestros
            servicios Dreamco
        </h2>

        <!--Carrusel de banner de servicios-->
        <div class="animate-fadeInUp w-full">
            <x-carrusel :carruselOptions="$carruselServicios" maxWidthClass="max-w-full" roundedClass="rounded-0" lazyLoad="lazy" />
        </div>
    </section>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48">
        <h2 class="text-xl md:text-4xl dark:text-white text-center mt-12 mb-4 font-bold animate-fadeInRight">¿Por qué
            elegir
            dreamco?
        </h2>
        <p class="text-sm md:text-2xl opacity-80 dark:text-white/80 font-base mb-12 md:mb-16 animate-fadeInRight">
            Descubre que nos hace
            especial por sobre
            las
            alternativas tradicionales y disfruta de las mejores experiencias con Dreamco</p>

        <!--Grid de beneficios-->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
            <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                <h3 class="dark:text-white font-bold text-base md:text-2xl">Beneficio 1</h3>
                <p class="opacity-80 dark:text-white/80 text-xs md:text-sm text-center">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing
                    elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                <h3 class="dark:text-white font-bold text-base md:text-2xl">Beneficio 2</h3>
                <p class="opacity-80 dark:text-white/80 text-xs md:text-sm text-center">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing
                    elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                <h3 class="dark:text-white font-bold text-base md:text-2xl">Beneficio 3</h3>
                <p class="opacity-80 dark:text-white/80 text-xs md:text-sm text-center">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing
                    elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                <h3 class="dark:text-white font-bold text-base md:text-2xl">Beneficio 4</h3>
                <p class="opacity-80 dark:text-white/80 text-xs md:text-sm text-center">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing
                    elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                <h3 class="dark:text-white font-bold text-base md:text-2xl">Beneficio 5</h3>
                <p class="opacity-80 dark:text-white/80 text-xs md:text-sm text-center">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing
                    elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
            <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                <h3 class="dark:text-white font-bold text-base md:text-2xl">Beneficio 6</h3>
                <p class="opacity-80 dark:text-white/80 text-xs md:text-sm text-center">Lorem ipsum dolor sit amet,
                    consectetur
                    adipiscing
                    elit.
                    Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </div>
        </div>
    </section>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48">
        <h2 class="text-xl md:text-4xl dark:text-white text-center mt-12 mb-8 font-bold animate-fadeInLeft">¿Qué dicen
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

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48">
        <h2 class="text-2xl md:text-4xl dark:text-white text-center mt-12 mb-8 font-bold animate-fadeInDown">Preguntas
            frecuentes</h2>

        <div class="animate-fadeInLeft w-full">
            <x-accordion-propio :preguntasFrequentes="$preguntasFrequentes" />
        </div>
    </section>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-32">
        <h2 class="text-xl md:text-4xl dark:text-white text-center mt-12 mb-8 font-bold animate-fadeInScale">¿Listo
            para vivir
            la
            experiencia Dreamco?</h2>
        <p
            class="text-center text-sm md:text-xl opacity-80 dark:text-white/80 font-base mb-8 md:mb-16 animate-fadeInScale">
            Contacta con
            nosotros</p>

        <section class="grid grid-cols-1 lg:grid-cols-2 items-center gap-x-12 w-full justify-items-center">
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-6 lg:gap-10 mb-3">
                <header class="self-start animate-fadeInLeft">
                    <img src="{{ asset('img/fundador-dreamco.avif') }}"
                        alt="foto de jhon victor vidal fundador de Dreamco" class="w-20 lg:w-32 mb-2">
                    <h3 class="dark:text-white text-xs md:text-xl font-bold">Jhon Victor Vidal</h3>
                </header>
                <div class="max-w-72 animate-fadeInUp">
                    <p class="opacity-80 dark:text-white/80 font-normal text-xs md:text-base mb-4">
                        En DreamCo, nos esforzamos por ofrecer experiencias únicas y transformadoras para
                        nuestros
                        residentes.</p>
                    <p class="opacity-80 dark:text-white/80 font-normal text-xs md:text-base mb-4">
                        Si estás buscando un lugar donde puedas desarrollarte, conectar con otros y vivir una
                        experiencia
                        verdaderamente enriquecedora.</p>
                </div>
            </div>

            <x-form wire:submit.prevent="contactar"
                class="flex flex-col items-center gap-y-4 w-[90%] max-w-96 lg:max-w-full self-start border dark:border-white/80 pt-4 pb-6 px-8 rounded-xl animate-fadeInRight">
                <x-errors title="Ha habido un error"
                    description="Error al contactar con nosotros, intentelo mas tarde!" icon="o-face-frown" />

                <x-input label="Nombre:" class="py-2 px-4 rounded-md w-full" wire:model="form.nombre" />

                <x-input label="Correo:" class="py-2 px-4 rounded-md w-full" wire:model="form.correo" />

                <x-input label="Teléfono" class="py-2 px-4 rounded-md w-full" wire:model="form.telefono" />

                <x-textarea label="Mensaje" placeholder="Me gustaria contratar sus serv..." rows="3"
                    hint="Mandanos un mensaje con la inquietud" wire:model="form.mensaje" />

                <x-button type="submit" class="btn-primary" spinner="contactar">Contactar</x-button>
            </x-form>
        </section>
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

        .animate-header-carrusel {
            animation: fadeInRight 1.6s ease-in-out;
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
