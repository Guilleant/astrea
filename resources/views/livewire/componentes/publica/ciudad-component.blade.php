<div>
    <header class="relative w-full my-[72px]">
        <img class="aspect-video object-cover w-full h-[260px] md:h-[480px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]"
            src="{{ asset($ciudad['ruta_imagen']) }}" alt="salón de una casa con una mesa y varias sillas">

        <div
            class="absolute inset-0 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20 overflow-hidden">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold mb-2 md:my-4 text-white max-w-96"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">Habitaciones en {{ $ciudad['nombre'] }}
                </h1>
                <p class="text-sm md:text-xl font-medium text-white/80 w-full md:max-w-[620px]"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">{{ $ciudad['descripcion'] }}</p>
            </div>
        </div>
    </header>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-10 md:mt-32">
        <h2 class="text-xl md:text-4xl text-blue text-[#1ec1b1] text-center mt-12 mb-4 font-bold animate-fadeInUp">
            Colivings en {{ $ciudad['nombre'] }}
        </h2>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/80 font-base mb-4 animate-fadeInUp">
            Descubre todos los espacios y experiencias unicas en nuestros colivings en {{ $ciudad['nombre'] }}
        </p>

        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 justify-items-center gap-4 my-4">
            @foreach ($ciudad['habitaciones'] as $habitacion)
                <div
                    class="w-full flex flex-col overflow-hidden min-h-80 max-w-72 sm:max-w-full rounded-tr-[60px] md:rounded-tr-[80px] lg:rounded-tr[100px] animate-fadeInOpacity">
                    <img src="{{ asset('storage/' . $habitacion['galeria'][0]->rutafoto) }}" loading="lazy"
                        class="w-full h-full object-cover object-center" alt="{{ $habitacion['nombre'] }}">

                    <div class="px-4 pt-2 pb-6 bg-white text-[#1ec1b1]">
                        <h3 class="text-lg font-semibold sm:text-xl">{{ $habitacion['nombre'] }}</h3>
                        <p class="text-xs sm:text-sm mb-4">{{ $habitacion['descripcion'] }}</p>

                        <div class="mt-auto flex items-center gap-x-2">
                            <a class="btn-sm text-xs sm:text-sm text-white py-2 px-3 rounded-md bg-[#1ec1b1] transition hover:brightness-110"
                                href="{{ route('habitacion', ['id' => $habitacion['id']]) }}">Ver
                                mas</a>

                            {{-- <button data-modal-target="modal-habitacion-{{ $habitacion['id'] }}"
                                data-modal-hide="modal-habitacion-{{ $habitacion['id'] }}"
                                class="btn-sm text-xs sm:text-sm px-6 py-1 bg-[#1ec1b1] text-white rounded-md transition hover:brightness-110">Arrendar</button> --}}
                        </div>
                    </div>
                </div>

                <!-- Modal detalles de la habitacion para pago -->
                <div id="modal-habitacion-{{ $habitacion['id'] }}" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-[90%] max-w-6xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-[#1ec1b1] rounded-lg shadow pb-8">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                                <h3 class="text-xl font-semibold text-white">
                                    Bluely, Convive, Innova, Comparte.
                                </h3>
                                <button type="button"
                                    class="text-white bg-transparent hover:bg-white hover:text-[#1ec1b1] rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                                    data-modal-hide="modal-habitacion-{{ $habitacion['id'] }}">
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
                                        <h3 class="text-lg md:text-2xl font-bold mb-2 text-red-500">
                                            {{ $habitacion['descripcion'] }}</h3>

                                        <!-- Dirección -->
                                        {{-- <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                                            <i class="fas fa-map-pin mr-2 text-gray-500 dark:text-gray-400"></i>
                                            {{ $habitacion->inmueble->direccion }}
                                        </p> --}}

                                        <!-- Habitaciones -->
                                        <div class="flex items-center mb-2">
                                            <svg class="w-4 h-4 text-white mr-1" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                            <span class="text-white">3
                                                habitaciones</span>
                                        </div>
                                        <!-- Baños -->
                                        <div class="flex items-center mb-4">
                                            <svg class="w-4 h-4 text-white mr-1" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            <span class="text-white">2 Baños</span>
                                        </div>
                                        <!-- Likes -->
                                        <div class="flex items-center mb-4">
                                            <i class="fas fa-heart mr-2 text-red-500 dark:text-red-400"></i>
                                            <span class="text-white">
                                                {{ $habitacion['likes'] }}</span>
                                        </div>
                                        <!-- Precio -->
                                        <div class="flex items-center mb-4">
                                            <span class="text-2xl font-bold text-white">
                                                <p class="mb-2 flex items-center">
                                                    $850,000
                                                </p>
                                            </span>
                                        </div>

                                        <br>
                                        <div class="flex justify-around">
                                            <button
                                                class="px-4 py-2 rounded-md bg-white text-[#1ec1b1]">Arrendar</button>
                                            <button data-modal-hide="modal-habitacion-{{ $habitacion['id'] }}"
                                                class="bg-white text-[#1ec1b1] px-4 py-2 rounded-md">Cancelar</button>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="flex flex-col items-center mb-20 lg:mb-32 w-full">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Actividades de la comunidad de colivings en {{ $ciudad['nombre'] }}
        </h2>
        <div class="relative flex flex-col-reverse md:flex-row items-center gap-8 px-6 lg:px-32 w-full h-screen">
            <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
                style="background-image: url('{{ asset('img/ciudad/actividades/actividad-1.jpg') }}');">

                <div class="w-full absolute -bottom-24 md:mt-auto md:bottom-0 animate-fadeInUp">
                    <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-2 md:text-8xl font-bold text-[#1ec1b1]">
                        Titulo de actividad
                    </h2>

                    <div
                        class="w-full flex flex-col md:flex-row items-center justify-between gap-12 px-6 md:px-20 lg:px-32 pt-12 pb-24 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
                        <div class="animate-fadeInDown">
                            <p class="text-sm md:text-lg text-[#1ec1b1]/80 font-base mb-4">Lorem ipsum dolor sit amet
                                consectetur adipisicing elit. Exercitationem cupiditate ea praesentium soluta! Illo est
                                esse necessitatibus aliquam! Velit earum officiis blanditiis quaerat facere.</p>
                            <p class="text-sm md:text-lg text-[#1ec1b1]/80 font-base">Lorem ipsum dolor sit amet
                                consectetur adipisicing elit. Atque molestias voluptatibus animi ea eaque!</p>
                        </div>

                        <div class="flex items-center gap-x-2 max-w-[400px] animate-fadeInUp">
                            <img src="{{ asset('img/ciudad/actividades/actividad-2.webp') }}" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">

                            <img src="{{ asset('img/ciudad/actividades/actividad-3.avif') }}" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div
            class="relative flex flex-col-reverse mt-24 md:mt-0 md:flex-row items-center gap-8 bg-white px-6 lg:px-32 w-full h-screen">
            <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]"
                style="background-image: url('{{ asset('img/ciudad/actividades/actividad-3.avif') }}');">

                <div class="w-full absolute -bottom-24 md:mt-auto md:bottom-0 animate-fadeInUp">
                    <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-2 md:text-8xl font-bold text-white text-right">
                        Titulo de actividad
                    </h2>

                    <div
                        class="w-full flex flex-col md:flex-row items-center justify-between gap-12 px-6 md:px-20 lg:px-32 py-12 pb-24 bg-[#1ec1b1] rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">

                        <div class="flex items-center gap-x-2 max-w-[400px] animate-fadeInUp">
                            <img src="{{ asset('img/ciudad/actividades/actividad-2.webp') }}" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">

                            <img src="{{ asset('img/ciudad/actividades/actividad-1.jpg') }}" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">
                        </div>

                        <div class="animate-fadeInDown">
                            <p class="text-sm md:text-lg text-white/80 font-base mb-4">Lorem ipsum dolor sit amet
                                consectetur adipisicing elit. Exercitationem cupiditate ea praesentium soluta! Illo est
                                esse necessitatibus aliquam! Velit earum officiis blanditiis quaerat facere.</p>
                            <p class="text-sm md:text-lg text-white/80 font-base">Lorem ipsum dolor sit amet
                                consectetur adipisicing elit. Atque molestias voluptatibus animi ea eaque!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        class="flex flex-col items-center px-3 mt-40 md:mt-0 md:px-20 lg:px-32 pb-20 lg:pb-32 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Valoraciones de estos colivings
        </h2>

        <!--Grid de testimonios-->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-10 justify-items-center">
            @foreach ($resenas as $resena)
                <div
                    class="flex items-center flex-col gap-y-4 p-8 bg-[#1ec1b1] w-[90%] max-w-80 min-h-80 rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[90px] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] animate-fadeInOpacity">
                    <header class="flex items-start self-start gap-x-8 mb-2">
                        <img src="{{ $resena['autor']['avatar'] }}" class="w-12 h-12 rounded-full object-cover" />
                        <h3 class="text-white font-bold text-xl md:text-2xl">{{ $resena['autor']['nombre'] }}</h3>
                    </header>
                    <p class="text-white text-sm md:text-base font-normal">{{ $resena['descripcion'] }}</p>

                    <div class="flex items-center justify-between mt-auto w-full">
                        <span class="self-start text-white/90">{{ $resena['estrellas'] }} ⭐</span>
                        <span class="self-end text-white/90">{{ $resena['fecha'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
