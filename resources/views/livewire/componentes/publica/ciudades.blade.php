<div>

    <header class="relative w-full  lg:mb-20 flex flex-col items-center">

        <img class="aspect-video object-cover max-h-[480px] w-full sm:rounded-bl-[40px] md:rounded-bl-[90px] lg:rounded-bl-[180px]"
            src="{{ asset('img/habitaciones/sala-colores.jpg') }}" alt="salón de una casa con una mesa y varias sillas">

        <div class="absolute inset-0 m-auto flex flex-col items-center justify-center">

            <div class="custom-select">

                <x-select :options="$listaCiudades" wire:model.live="ciudad">

                    <x-slot:prepend>

                        <x-icon name="o-map-pin" label="Busca tu habitación ideal" class=" px-2 h-5 text-[#1ec1b1]" />

                    </x-slot:prepend>

                </x-select>

            </div>

        </div>
    </header>

    @if ($ciudad != 0)


        <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-32">
            <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mb-4 font-bold animate-fadeInDown">
                Nuestros mejores espacios
            </h2>
            <p class="text-sm md:text-2xl text-[#1ec1b1]/70 font-base mb-8 animate-fadeInDown">
                Descubre nuestros colivings mejor valorados por nuestros clientes, rankeados usando sistema de
                valoración
            </p>

            <!--Grid de espacios-->
            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">

                @foreach ($listahabitaciones as $item)

                    @foreach ($item['habitaciones'] as $habitacion)

                   {{--  @dd($habitacion) --}}
                        <a href="{{ route('habitacion', $habitacion['hashed_id']) }}"
                            class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px] rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105"
                            style="border-radius: 0 0 90px 0">
                            @foreach ($item['galerias'] as $imagen)
                                @php
                                    $imagen = explode(',', $imagen);
                                    $imagen = substr($imagen[0], 7);
                                @endphp
                            @endforeach
                            <img src="{{ asset('storage/' . $imagen) }}" class="min-h-80 rounded-md object-cover" />
                            <div class="flex px-2 w-full absolute top-2 gap-2 items-center justify-between ">
                                <h3 class="text-white text-base font-bold ">
                                    {{ $item['ciudad'] }}
                                </h3>
                                <div class="flex gap-2 items-center ">

                                    <span class="  text-white font-bold text-xl lowercase ">
                                        {{ $habitacion['likes'] }}
                                    </span>
                                    <x-icon class="inline w-10 h-10 " name="o-heart" style="color: red; fill:red;" />
                                </div>
                            </div>

                            <span class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                                <strong class="text-white text-base">{{ $habitacion['descripcion'] }} </strong>
                            </span>
                        </a>
                    @endforeach
                @endforeach
            </div>
        </section>
    @endif
    
    @if ($ciudad == 0)
        <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-32">
            <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mb-4 font-bold animate-fadeInDown">
                Nuestros mejores espacios
            </h2>
            <p class="text-sm md:text-2xl text-[#1ec1b1]/70 font-base mb-8 animate-fadeInDown">
                Descubre nuestros colivings mejor valorados por nuestros clientes, rankeados usando sistema de
                valoración
            </p>

            <!--Grid de espacios-->
            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">

                @foreach ($inmueblesPorCiudades as $inmuebleCiudad)
                    @php

                        $imagen = $inmuebleCiudad->galeria;
                        $imagen = explode(',', $imagen);
                        $imagen = substr($imagen[0], 9, -1);
                        $nombre = substr($inmuebleCiudad->descripcion, 0, 15);
                    @endphp
                    <a href="{{ route('habitacion', $inmuebleCiudad->encoded_id) }}"
                        class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px] rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105"
                        style="border-radius: 90px 0 90px 0">
                        <img src=" {{ asset('storage/' . $imagen) }}" class="min-h-80 rounded-md object-cover" />
                        <div class="flex top-0 flex-row absolute items-end right-2" style="width: 80%">

                            {{--  <h3 class="text-white text-xl md:text-2xl font-bold  top-2 right-2">
                                {{ $inmuebleCiudad->descripcion }}
                            </h3> 
                            <x-icon class="size-2 md:size-6 -mt-1  ml-3 gap-4" name="o-heart"
                                style="color: red; fill:red;" /> --}}
                        </div>

                        <span class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                            <strong class="text-white"> {{ $inmuebleCiudad->ciudad->nombre }} </strong>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif



</div>

{{-- @assets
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
@endassets --}}
