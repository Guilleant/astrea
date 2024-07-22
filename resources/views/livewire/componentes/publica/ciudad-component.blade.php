<div>
    <header class="relative w-full my-[72px]">
        <img class="aspect-video object-cover w-full h-[260px] md:h-[480px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]"
            src="{{ $ciudad->galeria->count() > 0 ? asset($ciudad->galeria[0]->rutafoto) : asset('img/ciudad/default.avif') }}"
            alt="salón de una casa con una mesa y varias sillas">

        <div
            class="absolute inset-0 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20 overflow-hidden">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold mb-2 md:my-4 text-white max-w-96"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">Habitaciones en {{ $ciudad['nombre_municipio'] }}
                </h1>
                <p class="text-sm md:text-xl font-medium text-white/80 w-full md:max-w-[620px]"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                    {{ $ciudad->galeria->count() > 0
                        ? $ciudad->galeria[0]->descripcion
                        : 'Disfruta de los colivings de ' . $ciudad->nombre_municipio }}
                </p>
            </div>
        </div>
    </header>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-10 md:mt-32">
        <h2 class="text-xl md:text-4xl text-blue text-[#1ec1b1] text-center mt-12 mb-4 font-bold animate-fadeInUp">
            Colivings en {{ $ciudad['nombre_municipio'] }}
        </h2>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/80 font-base mb-4 animate-fadeInUp">
            Descubre todos los espacios y experiencias unicas en nuestros colivings en {{ $ciudad['nombre_municipio'] }}
        </p>

        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 justify-items-center gap-4 my-4">
            @forelse ($ciudad->habitaciones as $habitacion)
                <div
                    class="w-full flex flex-col overflow-hidden min-h-80 max-w-72 sm:max-w-full rounded-tr-[60px] md:rounded-tr-[80px] lg:rounded-tr[100px] animate-fadeInOpacity">
                    <img src="{{ asset('storage/' . str_replace('public/', '', $habitacion['galeria'][0]->rutafoto)) }}"
                        class="w-full h-full object-cover object-center" alt="{{ $habitacion['nombre'] }}">

                    <div class="px-4 pt-2 pb-6 bg-white text-[#1ec1b1]">
                        <h3 class="text-lg font-semibold sm:text-xl">{{ $habitacion['nombre'] }}</h3>
                        <p class="text-xs sm:text-sm mb-4">{{ $habitacion['descripcion'] }}</p>

                        <div class="mt-auto flex items-center gap-x-2">
                            <a class="btn-sm text-xs sm:text-sm text-white py-2 px-3 rounded-md bg-[#1ec1b1] transition hover:brightness-110"
                                href="{{ route('habitacion', ['id' => $habitacion['id']]) }}">Ver
                                mas</a>

                            @if ($habitacion['estado'] == 'Disponible')
                                <button wire:click="abrirModalHabitacion({{ $habitacion['id'] }})"
                                    class="btn-sm text-xs sm:text-sm text-white py-2 px-3 rounded-md bg-[#1ec1b1] transition hover:brightness-110">
                                    Arrendar
                                </button>
                            @else
                                <button
                                    class="btn-sm text-xs sm:text-sm text-white py-2 px-3 rounded-md bg-[#1ec1b1] opacity-50 flex items-center gap-x-2"
                                    disabled>
                                    <x-icon name="o-face-frown" class="w-5 h-5" />
                                    <span>
                                        No disponible
                                    </span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

            @empty
                <article class="bg-[#1ec1b1] text-white rounded-xl px-8 py-10 mx-auto col-span-3">
                    <h3 class="text-xl md:text-2xl font-bold mb-1">No hay habitaciones actualmente</h3>
                    <p class="text-base md:text-lg font-base text-opacity-80">Sigue explorando nuestro pagina, no te
                        arrepentiras...</p>
                </article>
            @endforelse
        </div>
    </section>

    <section class="flex flex-col items-center mb-20 lg:mb-32 w-full">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Actividades de la comunidad de colivings en {{ $ciudad['nombre'] }}
        </h2>
        <div
            class="relative flex flex-col-reverse md:flex-row items-center gap-8 px-6 lg:px-32 w-full h-[560px] md:h-[700px]">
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
            class="relative flex flex-col-reverse mt-24 md:mt-0 md:flex-row items-center gap-8 bg-white px-6 lg:px-32 w-full h-[560px] md:h-[700px]">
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
            Reseñas de estos colivings
        </h2>

        <!--Grid de testimonios-->
        <div
            class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-10 justify-items-center">
            @forelse ($resenas as $resena)
                <div
                    class="flex items-center flex-col gap-y-4 p-8 bg-[#1ec1b1] w-[90%] max-w-80 min-h-80 rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[90px] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] animate-fadeInOpacity">
                    <p class="text-white text-sm md:text-base font-normal mt-6 mb-2">{{ $resena['descripcion'] }}</p>

                    <div class="flex items-center justify-between mt-auto w-full">
                        <span class="self-start text-white/90">{{ $resena['estrellas'] }} ⭐</span>
                        <span class="self-end text-white/90">{{ substr($resena['created_at'], 0, -8) }}</span>
                    </div>
                </div>
            @empty
                <article class="bg-[#1ec1b1] text-white rounded-xl px-8 py-10 mx-auto col-span-3">
                    <h3 class="text-xl md:text-2xl font-bold mb-1">No hay reseñas actualmente</h3>
                    <p class="text-base md:text-lg font-base text-opacity-80">Siempre puedes explorar nuevas
                        experiencias</p>
                </article>
            @endforelse
        </div>
    </section>

    <x-modal wire:model="modalHabitacion" title="Información de la habitación" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        @if ($modalHabitacion && $habitacionSeleccionada)
            <!-- Modal detalles de la habitacion para pago -->
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <div
                    class="w-full h-full bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden flex flex-col md:flex-row">

                    <div class="relative w-full">
                        <!-- Carrusel -->
                        <div class="carousel-inner relative overflow-hidden w-full h-[70vh]">
                            <picture class="galeria flex w-full h-full">
                                @if ($habitacion)
                                    @foreach ($habitacionSeleccionada->galeria as $item)
                                        <img src="{{ asset('storage/' . $item->rutafoto) }}" alt="room-image"
                                            class="w-0 object-cover opacity-80 hover:cursor-crosshair hover:w-full hover:opacity-100">
                                    @endforeach
                                @endif
                            </picture>
                        </div>

                        @switch($habitacionSeleccionada['estado'])
                            @case('Disponible')
                                <div class="absolute top-2 left-2 bg-green-500 text-white px-2 py-1 rounded-full">
                                    {{ $habitacionSeleccionada->estado }}
                                </div>
                            @break

                            @case('No disponible')
                                <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded-full">
                                    {{ $habitacionSeleccionada->estado }}
                                </div>
                            @break

                            @case('En revisión')
                                <div class="absolute top-2 left-2 bg-yellow-500 text-white px-2 py-1 rounded-full">
                                    {{ $habitacionSeleccionada->estado }}
                                </div>
                            @break

                            @default
                        @endswitch
                    </div>
                </div>

                <!-- DATOS DEL INMUEBLE -->
                <div class="md:w-1/2 p-4">
                    <!-- Descripción -->
                    <h3 class="text-lg md:text-xl font-bold mb-2 text-black/80 dark:text-white">
                        {{ $habitacionSeleccionada['descripcion'] }}</h3>

                    <!-- Dirección -->
                    <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                        <i class="fas fa-map-pin mr-2 text-gray-500 dark:text-gray-400"></i>
                        {{ $habitacionSeleccionada->inmueble->direccion }}
                    </p>

                    <div class="grid grid-cols-2 items-center w-full gap-x-6">
                        @forelse ($habitacionSeleccionada->caracteristicas as $item)
                            <div class="flex flex-col mb-3 mt-1">
                                <span class="text-gray-600 dark:text-gray-300 text-sm flex items-center gap-x-1">
                                    <x-icon name="o-check" class="w-4 h-4" />
                                    <strong>{{ $item->caracteristica?->nombre }}:</strong>
                                </span>
                                <p>
                                    {{ $item->descripcion }}
                                </p>
                            </div>
                        @empty
                            <span class="text-gray-800 dark:text-gray-300">Sin caracteristicas</span>
                        @endforelse
                    </div>

                    <!-- Likes -->
                    <div class="flex items-center mb-4 gap-x-1">
                        <x-icon name="o-hand-thumb-up" class="w-4 h-4" />
                        <span class="text-gray-600 dark:text-gray-300 flex items-center">
                            {{ $habitacionSeleccionada['likes'] }}</span>
                    </div>
                    <!-- Precio -->
                    <div class="flex items-center mb-4">
                        <span class="text-2xl font-bold text-white">
                            <p class="mb-2 flex items-center text-gray-600 dark:text-gray-300">
                                {{ $habitacionSeleccionada['precio'] }} <span class="text-sm">/mes</span>
                            </p>
                        </span>
                    </div>

                    <br>
                    <div class="flex justify-around">
                        <button onclick="alert('Coming soon')"
                            class="px-4 py-2 rounded text-white bg-[#1ec1b1] transition-transform hover:scale-110">Arrendar</button>
                        <button wire:click="modalHabitacion = false"
                            class="px-4 py-2 rounded text-white bg-[#1ec1b1] transition-transform hover:scale-110">Cancelar</button>
                    </div>
                </div>

            </div>
        @endif
    </x-modal>
</div>
