<div>
    <section class="flex items-center gap-x-12 mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-32 overflow-hidden">
        <div id="default-carousel" class="relative w-full animate-carruselUp" data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                @foreach ($habitacion['galeria'] as $imagen)
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="https://png.pngtree.com/background/20231101/original/pngtree-a-3d-rendered-look-into-the-interior-of-a-video-gamer-picture-image_5835284.jpg"
                            class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                            alt="...">
                    </div>
                @endforeach
            </div>
            <!-- Slider indicators -->
            <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
                @foreach ($habitacion['galeria'] as $index => $item)
                    <button type="button" class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-gray-400' }}"
                        aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ (int) $index + 1 }}"
                        data-carousel-slide-to="{{ $index }}"></button>
                @endforeach
            </div>
        </div>

        <div class="max-w-96 animate-header-text">
            <h1
                class="text-xl md:text-4xl text-blue dark:text-white text-center mt-12 mb-4 font-bold animate-fadeInScale">
                Habitación en {{ $habitacion['ciudad'] }}
            </h1>
            <p class="text-base md:text-xl opacity-80 dark:text-white/80 font-base mb-10 animate-fadeInUp">
                {{ $habitacion['descripcion'] }}
            </p>
            <div class="flex flex-col gap-1">
                <span class="font-medium text-sm md:text-base">{{ $habitacion['ciudad'] }}</span>
                <span class="font-medium text-sm md:text-base">${{ $habitacion['precio'] }} mes</span>
            </div>
        </div>
    </section>

    <section class="flex items-center justify-between gap-20 mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-32">
        <div class="animate-fadeInUp">
            <h2 class="text-xl md:text-4xl text-blue dark:text-white mb-4 font-bold">
                Destacada entre nomadas digitales
            </h2>
            <p class="text-sm md:text-2xl opacity-80 dark:text-white/80 font-base mb-4">
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores animi eos cumque.
            </p>
        </div>

        <x-card class="border rounded-xl min-w-72 flex flex-col items-center animate-fadeInScale">
            <div class="flex items-center p-4">
                <span class="text-lg md:text-xl border border-y-0 border-l-0 border-r-white/80 pr-4 h-full">22
                    reseñas</span>
                <span class="text-lg md:text-xl pl-4">4.8 <x-icon class="-mt-1" name="o-star" /></span>
            </div>
        </x-card>
    </section>

    <section
        class="flex flex-col md:flex-row items-center justify-between gap-20 py-10 px-3 md:px-20 lg:px-32 mb-20 lg:mb-48 mt-32 border border-x-0 border-y-white/40 animate-fadeInUp">
        <div class="flex items-center gap-x-4">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQB8zFRw2nmxcuH70PPqD-OHsxj6SRqVw9QYw&s"
                alt="foto de perfil de maria luisa gonzales" class="rounded-full size-12 mb-auto overflow-hidden">
            <div>
                <h2 class="text-xl md:text-2xl text-blue dark:text-white mb-2 font-bold">
                    Arrendatario: Maria Luisa Gonzales
                </h2>
                <p class="text-sm md:text-lg opacity-80 dark:text-white/80 font-base">
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores animi eos cumque.
                </p>
            </div>
        </div>
        <button class="py-2 px-4 text-white bg-indigo-500 rounded-md self-end">Contactar</button>
    </section>

    <section class="flex flex-col items-center justify-between gap-20 mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-32">
        <h2 class="text-xl md:text-4xl text-blue dark:text-white mb-4 font-bold animate-fadeInUp">
            Caracteristicas del inmueble
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-center gap-x-4 gap-y-8 w-full">
            <p class="text-sm md:text-base text-center animate-fadeInUp">3 habitaciones</p>

            <p class="text-sm md:text-base text-center animate-fadeInUp">2 baños</p>

            <p class="text-sm md:text-base text-center animate-fadeInUp">Parqueadero cercano</p>

            <p class="text-sm md:text-base text-center animate-fadeInUp">Fibra optica simetrica</p>

            <p class="text-sm md:text-base text-center animate-fadeInUp">Cocina moderna</p>
        </div>
    </section>

    <section class="flex flex-col items-center justify-between mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-32">
        <h2 class="text-xl md:text-4xl text-blue dark:text-white mb-8 font-bold animate-fadeInUp">
            Opiniones acerca del inmueble
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($habitacion['resenas'] as $resena)
                <div class="flex flex-col items-center gap-1 border p-4 rounded-lg animate-fadeInUp">
                    <div class="flex items-center self-start gap-x-2">
                        <span class="text-sm md:text-lg">
                            {{ $resena['estrellas'] }}<x-icon name="o-star" class="-mt-1" />
                        </span>

                        <span>-</span>

                        <span class="text-xs md:text-sm">{{ $resena['fecha'] }}</span>
                    </div>
                    <p class="text-sm md:text-base mb-7 self-start">{{ $resena['descripcion'] }}</p>
                    <div class="flex items-center gap-4 self-start mt-auto">
                        <img src="https://w7.pngwing.com/pngs/527/663/png-transparent-logo-person-user-person-icon-rectangle-photography-computer-wallpaper.png"
                            alt="foto de perfil de maria luisa gonzales" class="rounded-full w-16 h-16 overflow-hidden">
                        <div>
                            <h3 class="text-lg md:text-xl">{{ $resena['autor']['nombre'] }}</h3>
                            <p class="text-sm md:text-base opacity-80 dark:text-white/80">
                                {{ $resena['autor']['ciudad'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>

@assets
    <!-- Animaciones usando el viewport y el scroll (animation-timeline) -->
    <style>
        /* Animar elemento para que salga desde la izquierda hacia la derecha con una opacidad de 1 a 0 */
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

        .animate-header-text {
            animation: fadeInRight 1.6s ease-in-out;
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

        .animate-carruselUp {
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
