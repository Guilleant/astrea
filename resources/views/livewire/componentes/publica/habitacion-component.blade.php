<div>
    @php
        $galeria = $habitacion->galerias->pluck('rutafoto');
        $imagen = substr($galeria[0], 7);
    @endphp
    <header class="relative w-full overflow-hidden flex justify-center my-[72px]">
        <img class="aspect-video object-cover w-full max-h-[480px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]"
            src="{{ asset('storage/' . $imagen) }}" alt="salón de una casa con una mesa y varias sillas">

        <div class="absolute bottom-1/3 mx-3 md:mx-20 lg:mx-32">
            <h1 class="text-2xl md:text-6xl font-bold my-4 text-white/80 animate-header-text"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">{{ $habitacion->descripcion }}
            </h1>
            {{--      <p class="text-xl md:text-2xl font-bold my-4 text-white/80 animate-header-text"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">{{ $habitacion->descripcion }}</p> --}}
        </div>
    </header>

    <section
        class="flex flex-col md:flex-row items-center bg-white md:py-12 px-3 md:px-20 lg:px-32 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] w-full">
        <article class="flex flex-col gap-1 animate-fadeInUp md:w-[30%]">
            <h2 class="text-2xl md:text-4xl text-[#1ec1b1] mb-2 font-bold uppercase">
                {{ $habitacion->descripcion }}
            </h2>

            {{-- <p class="text-base md:text-xl text-[#1ec1b1]/80 font-base mb-4">
                {{ $habitacion->descripcion }}
            </p> --}}

            <p class="text-base md:text-xl text-[#1ec1b1]/80 font-base mb-2">
                {{ $habitacion->inmueble->direccion }}
            </p>
            <span
                class="text-[#1ec1b1]/80 font-base text-sm md:text-base">{{ $habitacion->inmueble->ciudad->nombre }}</span>
            <span class="text-[#1ec1b1]/80 font-base text-sm md:text-base">${{ $habitacion->inmueble->canon }}
                mes</span>
        </article>
        <div id="default-carousel"
            class="relative w-full md:w-[70%] overflow-hidden rounded-tr-[40px] md:rounded-tr-[60px] lg:rounded-tr-[80px] animate-fadeInOpacity"
            data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="h-56 rounded-lg md:h-96">
                @foreach ($galeria as $imagen)
                    @php
                        $imagen = substr($imagen, 7);
                    @endphp

                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="{{ asset('storage/' . $imagen) }}" class="w-full h-full object-cover -z-10"
                            alt="imagen de habitacion en {{ $habitacion['ciudad'] }}">
                    </div>
                @endforeach
            </div>

            <!-- Slider controls -->
            <div class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-prev>
                <span
                    class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                    <svg class="w-3 h-3 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 1 1 5l4 4" />
                    </svg>
                    <span class="sr-only">Previous</span>
                </span>
            </div>
            <div class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-next>
                <span
                    class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                    <svg class="w-3 h-3 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 9 4-4-4-4" />
                    </svg>
                    <span class="sr-only">Next</span>
                </span>
            </div>
        </div>
    </section>

    <section
        class="flex flex-col md:flex-row items-center justify-between gap-10 md:gap-20 py-16 px-3 md:px-20 lg:px-32 mb-20 lg:mb-48 bg-[#1ec1b1]">
        <div class="animate-fadeInUp">
            <h2 class="text-xl md:text-2xl text-white mb-4 font-bold">
                Calificaciones y estrellas de esta habitación
            </h2>
            <p class="text-sm md:text-lg text-white/80 font-base mb-4">
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores animi eos cumque.
            </p>
        </div>
        @php
            $resenas = $habitacion->resenas;
            if ($resenas) {
                $total = 0;
                $numresenas = 0;
                foreach ($resenas as $resena) {
                    $total += $resena['estrellas'];
                    $numresenas++;
                }
                $cantidad = count($resenas) == 0 ? 1 : count($resenas);
                $promedio = $total / $cantidad;
            }
        @endphp
        <article class="border rounded-xl min-w-72 flex flex-col items-center bg-white px-6 py-8 animate-fadeInOpacity">
            <div class="flex items-center p-4 text-[#1ec1b1] m-auto">
                <span class="text-lg md:text-xl border border-y-0 border-l-0 border-r-[#1ec1b1]/80 pr-4 h-full">
                    {{ $numresenas }}
                    reseñas</span>
                <span class="text-lg md:text-xl pl-4">{{ number_format($promedio, 1, '.', '') }} <x-icon class="-mt-1"
                        name="o-star" /></span>
            </div>
        </article>
    </section>

    <section class="relative flex items-center gap-8 px-6 lg:px-32 mb-20 lg:mb-48 h-80">
        <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
            style="background-image: url('{{ asset('storage/' . $imagen) }}');">

            <div class="w-full h-full absolute -bottom-24 animate-fadeInUp">
                <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-1 md:-mb-2 md:text-8xl font-bold text-white">
                    Caracteristicas
                </h2>

                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-center  gap-x-4  py-6 w-full h-full bg-[#1ec1b1] text-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">

                    @foreach ($caracteristicas as $caracteriristica)
                        @foreach ($habitacion->caracteristicas as $item)
                            @if ($caracteriristica->id == $item->id)
                                <p class="text-sm md:text-base px-3 md:px-20 lg:px-32 py-2">
                                    <strong>{{ $caracteriristica->nombre }}: </strong>{{ $item->descripcion }}
                                </p>
                            @endif
                        @endforeach
                    @endforeach

                </div>
            </div>
        </div>
    </section>


    <section class="flex flex-col gap-y-0 items-center gap-8 my-20 md:my-56 lg:y-80">
        <h2 class="text-4xl md:text-8xl font-bold -mb-1 md:-mb-2 text-[#1ec1b1] self-end px-3 md:px-20 lg:px-32">
            Reseñas
        </h2>
        <div class="flex px-3 md:px-20 lg:px-32 flex-col md:flex-row items-center bg-white rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">

            <div class="">
                <h3 class="text-2xl md:text-4xl text-[#1ec1b1] mb-2 font-bold uppercase" >Reseñas de la comunidad</h3>
                <p class="text-base md:text-xl text-[#1ec1b1]/80 font-base mb-2" >Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptates.</p>
            </div>

            <div
                class="w-full grid grid-cols-1 lg:grid-cols-2  gap-8 py-10 ">
                @foreach ($habitacion['resenas'] as $resena)
                    <div
                        class="flex flex-col items-center gap-1 border py-10 px-12 bg-[#1ec1b1] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[80px] animate-fadeInUp">
                        <div class="flex items-center self-start gap-x-2 text-white">
                            <span class="text-sm md:text-lg">
                                {{ $resena['estrellas'] }}<x-icon name="o-star" class="-mt-1" />
                            </span>

                            <span>-</span>

                            <span class="text-xs md:text-sm">{{ substr($resena['created_at'], 0, -8) }}</span>
                        </div>
                        <p class="text-sm md:text-base mb-7 self-start text-white">{{ $resena['descripcion'] }}</p>
                        <div class="flex flex-row-reverse items-center gap-1 md:gap-4 self-end mt-auto">
                            <img src="https://w7.pngwing.com/pngs/527/663/png-transparent-logo-person-user-person-icon-rectangle-photography-computer-wallpaper.png"
                                alt="foto de perfil de maria luisa gonzales"
                                class="rounded-full size-8 md:size-12 overflow-hidden">

                            <h3 class="text-lg md:text-xl text-white">Autor </h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer
        class="w-full flex flex-col md:flex-row justify-between gap-x-5 px-3 md:px-20 lg:px-32 bg-white border-t-2 border-t-[#1ec1b1] fixed bottom-0 right-0 left-0 py-8">
        <div class="flex flex-col">
            <h3 class="text-xl md:text-2xl text-[#1ec1b1] font-bold">{{ $habitacion->descripcion }}</h3>
            <p class="text-sm font-medium md:text-base text-[#1ec1b1]">{{ $habitacion->inmueble->canon }} mes</p>
        </div>
        <button wire:click="modalArrendar" class="px-6 py-1 bg-[#1ec1b1] text-white rounded-xl">Arrendar</button>
    </footer>




    <x-modal wire:model="OpenModalArrendar" title="Información de la habitación" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        @if ($OpenModalArrendar)

            <div id="modal-habitacion-{{ $habitacion->id }}" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-[90%] max-w-6xl max-h-full">
                    <!-- Modal content -->
                    <div class="relative bg-[#1ec1b1] rounded-lg shadow pb-8">
                        <!-- Modal header -->
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                            <h3 class="text-xl font-semibold text-white">
                                Bluely, Convive, Innova, Comparte.
                            </h3>
                            <button type="button"
                                class="text-white bg-transparent hover:bg-white hover:text-[#1ec1b1] rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                                data-modal-hide="modal-habitacion-{{ $habitacion->id }}">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <div class="p-4 md:p-5 space-y-4 flex flex-col md:flex-row items-center gap-8 md:gap-14">

                            <div class="flex md:grid-cols-2 gap-4">
                                <div
                                    class="w-full bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden flex flex-col md:flex-row">

                                    <div class="relative w-full">
                                        <!-- Carrusel -->
                                        <div class="carousel-inner relative overflow-hidden w-full">
                                            <section>
                                                @if ($habitacion)
                                                    @foreach ($habitacion->galeria as $item)
                                                        <img src="{{ asset('storage/' . $item->rutafoto) }}"
                                                            alt="room-image">
                                                    @endforeach
                                                @endif
                                            </section>
                                        </div>

                                        @switch($habitacion['estado'])
                                            @case('Disponible')
                                                <div
                                                    class="absolute top-2 left-2 bg-green-500 text-white px-2 py-1 rounded-full">
                                                    {{ $habitacion->estado }}
                                                </div>
                                            @break

                                            @case('No disponible')
                                                <div
                                                    class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded-full">
                                                    {{ $habitacion->estado }}
                                                </div>
                                            @break

                                            @case('En revisión')
                                                <div
                                                    class="absolute top-2 left-2 bg-yellow-500 text-white px-2 py-1 rounded-full">
                                                    {{ $habitacion->estado }}
                                                </div>
                                            @break

                                            @default
                                        @endswitch
                                    </div>
                                </div>

                                <!-- DATOS DEL INMUEBLE -->
                                <div class="md:w-1/2 p-4">
                                    <!-- Descripción -->
                                    <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">
                                        {{ $habitacion->descripcion }}</h3>

                                    <!-- Dirección -->
                                    <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                                        <i class="fas fa-map-pin mr-2 text-gray-500 dark:text-gray-400"></i>
                                        {{ $habitacion->inmueble->direccion }}
                                    </p>

                                    <!-- Habitaciones -->
                                    <div class="flex items-center mb-2">
                                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                        </svg>
                                        <span class="text-gray-600 dark:text-gray-300">3
                                            habitaciones</span>
                                    </div>
                                    <!-- Baños -->
                                    <div class="flex items-center mb-4">
                                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-gray-600 dark:text-gray-300">2 Baños</span>
                                    </div>
                                    <!-- Likes -->
                                    <div class="flex items-center mb-4">
                                        <i class="fas fa-heart mr-2 text-red-500 dark:text-red-400"></i>
                                        <span class="text-gray-600 dark:text-gray-300">
                                            {{ $habitacion->likes }}</span>
                                    </div>
                                    <!-- Precio -->
                                    <div class="flex items-center mb-4">
                                        <span class="text-2xl font-bold text-gray-800 dark:text-white">
                                            <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                                                $850,000
                                            </p>
                                        </span>
                                    </div>

                                    <br>
                                    <div class="flex justify-around">
                                        <x-button label="Editar" class="px-4 py-2 rounded text-white bg-[#1ec1b1]"
                                            style="color: aliceblue;" />
                                        <x-button label="Cancelar"
                                            data-modal-hide="modal-habitacion-{{ $habitacion->id }}"
                                            class="text-white bg-[#1ec1b1]" />
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endif

    </x-modal>



</div>
