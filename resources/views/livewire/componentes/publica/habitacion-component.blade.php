<div>
    <header class="relative w-full overflow-hidden flex justify-center mb-32 mt-[72px] md:mt-28 lg:mt-[72px]">
        <img class="aspect-video object-cover w-full h-[300px] lg:h-[340px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]"
            src="{{ asset('storage/' . str_replace('public/', '', $habitacion->galeria[0]->rutafoto)) }}"
            alt="salón de una casa con una mesa y varias sillas">

        <div class="absolute bottom-1/4 lg:bottom-1/3 mx-3 md:mx-20 lg:mx-32">
            <h1 class="text-xl md:text-4xl font-bold my-4 text-white/80 animate-header-text"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">{{ $habitacion->descripcion }}
            </h1>
        </div>
    </header>

    <section
        class="flex flex-col md:flex-row items-center gap-3 bg-white py-12 px-3 md:px-20 lg:px-32 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] w-full">
        <article class="flex flex-col gap-1 animate-fadeInUp md:w-[40%]">
            <h2 class="text-lg md:text-xl lg:text-3xl text-[#1ec1b1] mb-2 font-bold">
                {{ $habitacion->descripcion }}
            </h2>

            <p class="text-base md:text-lg lg:text-2xl text-[#1ec1b1]/80 font-base mb-2">
                {{ $habitacion->inmueble->direccion }}
            </p>
            <span
                class="text-[#1ec1b1]/80 font-base text-sm md:text-base">{{ $habitacion->inmueble->ciudad->nombre }}</span>
            <span class="text-[#1ec1b1]/80 font-base text-sm md:text-base">${{ $habitacion->precio }}
                mes</span>
        </article>
        <div id="default-carousel"
            class="relative w-full md:w-[70%] overflow-hidden rounded-tr-[40px] md:rounded-tr-[60px] lg:rounded-tr-[80px] animate-fadeInOpacity"
            data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="h-56 rounded-lg md:h-96">
                @foreach ($habitacion->galeria->pluck('rutafoto') as $imagen)
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="{{ asset('storage/' . str_replace('public/', '', $imagen)) }}"
                            class="w-full h-full object-cover -z-10"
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

    @if ($habitacion->resenas->count() > 0)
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
            <article
                class="border rounded-xl min-w-72 flex flex-col items-center bg-white px-6 py-8 animate-fadeInOpacity">
                <div class="flex items-center p-4 text-[#1ec1b1] m-auto">
                    <span class="text-lg md:text-xl border border-y-0 border-l-0 border-r-[#1ec1b1]/80 pr-4 h-full">
                        {{ $numresenas }}
                        reseñas</span>
                    <span class="text-lg md:text-xl pl-4">{{ number_format($promedio, 1, '.', '') }} <x-icon
                            class="-mt-1" name="o-star" /></span>
                </div>
            </article>
        </section>
    @endif


    <section class="relative flex items-center gap-8 px-6 lg:px-32 mb-24 lg:mb-48 h-[520px] md:h-[700px]">
        <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
            style="background-image: url('{{ asset('storage/' . $imagen) }}');">

            <div class="w-full absolute -bottom-8 animate-fadeInUp">

                <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-1 md:-mb-2 md:text-8xl font-bold text-white">
                    Caracteristicas
                </h2>

                <div
                    class="grid grid-cols-2 lg:grid-cols-3 items-center gap-4 md:gap-8 py-10 w-full h-full bg-[#1ec1b1] text-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">

                    @if ($habitacion->caracteristicas->count() > 0)
                        @foreach ($caracteristicas as $caracteriristica)
                            @foreach ($habitacion->caracteristicas as $item)
                                @if ($caracteriristica->id == $item->caracteristica_id)
                                    {{-- {{ dd($item) }} --}}
                                    <p
                                        class="text-sm md:text-base px-3 md:px-20 lg:px-32 py-2 text-white flex flex-col">
                                        <strong>{{ $caracteriristica->nombre }}: </strong>
                                        <span class="font-normal">{{ $item->descripcion }}</span>
                                    </p>
                                @endif
                            @endforeach
                        @endforeach
                    @else
                        <div class="w-full flex justify-center">
                            <article class="bg-white text-[#1ec1b1] max-w-80 rounded-xl p-4">
                                <h3 class="text-xl md:text-2xl font-bold mb-1">Habitación sin caracteristicas aún!</h3>
                                <p class="text-base md:text-lg font-base text-opacity-80">Siempre puedes explorar nuevas
                                    experiencias</p>
                            </article>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    <section class="relative flex items-center gap-8 px-6 lg:px-32 mb-24 lg:mb-48 h-[500px]">
        <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]"
            style="background-image: url('{{ asset('storage/' . $imagen) }}');">

            <div class="w-full absolute -bottom-8 animate-fadeInUp">
                <h2
                    class="text-right mr-3 md:mr-20 lg:mr-32 text-4xl -mb-1 md:-mb-2 md:text-8xl font-bold text-[#1ec1b1]">
                    Valoraciones
                </h2>

                <div
                    class="grid grid-cols-2 lg:grid-cols-3 items-center justify-items-center md:justify-items-start px-3 md:px-20 lg:px-32 gap-8 md:gap-10 py-10 w-full h-full text-[#1ec1b1] bg-white rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">

                    @forelse ($valoraciones as $valoracion)
                        <div class="text-sm md:text-xl text-[#1ec1b1] flex flex-col px-2">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-1 md:gap-4 mb-2">
                                <strong>{{ $valoracion['nombre'] }}</strong>

                                <span class="bg-[#1ec1b1] text-white text-xs font-medium me-2 px-2.5 py-0.5 rounded">
                                    {{ $valoracion['valoracion'] }}{{ $valoracion['nombre'] == 'Huella de carbono' ? ' Gg de CO2e' : '/5' }}
                                </span>
                            </div>
                            <p class="text-sm md:text-base font-normal">
                                {{ $valoracion['descripcion'] }}</p>
                        </div>
                    @empty
                        <div class="w-full flex justify-center">
                            <article class="bg-[#1ec1b1] text-white max-w-80 rounded-xl p-4">
                                <h3 class="text-xl md:text-2xl font-bold mb-1">Habitación sin valoraciones aún!</h3>
                                <p class="text-base md:text-lg font-base text-opacity-80">Siempre puedes explorar nuevas
                                    experiencias</p>
                            </article>
                        </div>
                    @endforelse

                </div>
            </div>
        </div>
    </section>

    <section class="relative flex items-center gap-8 px-6 lg:px-32 mb-24 lg:mb-48 h-96">
        <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
            style="background-image: url('{{ asset('storage/' . $imagen) }}');">

            <div class="w-full absolute -bottom-8 animate-fadeInUp">
                <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-1 md:-mb-2 md:text-8xl font-bold text-white">
                    Movilidad
                </h2>

                <div
                    class="grid grid-cols-2 lg:grid-cols-3 items-center gap-4 md:gap-8 px-3 md:px-20 lg:px-32 py-10 w-full h-full bg-[#1ec1b1] text-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">

                    @forelse ($movilidads as $movilidad)
                        <div class="text-sm md:text-xl text-white flex flex-col">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 md:gap-4 mb-1">
                                <strong>{{ $movilidad['nombre'] }}</strong>
                            </div>
                            <p class=" text-sm md:text-base font-normal">
                                {{ $movilidad['descripcion'] }}</p>
                        </div>
                    @empty
                        <div class="w-full flex justify-center">
                            <article class="bg-[#1ec1b1] text-white max-w-80 rounded-xl p-4">
                                <h3 class="text-xl md:text-2xl font-bold mb-1">Habitación sin valoraciones aún!</h3>
                                <p class="text-base md:text-lg font-base text-opacity-80">Siempre puedes explorar nuevas
                                    experiencias</p>
                            </article>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-col gap-y-0 items-center gap-8 mb-20 lg:mb-48">
        <h2 class="text-4xl md:text-8xl font-bold -mb-1 md:-mb-2 text-[#1ec1b1] self-end px-3 md:px-20 lg:px-32">
            Reseñas
        </h2>
        <div
            class="w-full flex px-3 md:px-20 lg:px-32 pt-20 md:pb-20 flex-col md:flex-row items-center justify-between bg-white rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">

            <div>
                <h3 class="text-2xl md:text-4xl text-[#1ec1b1] text-center md:text-left mb-2 font-bold uppercase">
                    Reseñas de la
                    comunidad</h3>
                <p class="text-base md:text-xl text-[#1ec1b1]/80 font-base mb-2">Lorem ipsum dolor sit amet consectetur
                    adipisicing elit. Quisquam, voluptates.</p>
            </div>

            @if (count($habitacion->resenas) == 0)
                <div class="w-full flex justify-center">
                    <article class="bg-[#1ec1b1] text-white max-w-80 rounded-xl p-4">
                        <h3 class="text-xl md:text-2xl font-bold mb-1">No hay reseñas actualmente</h3>
                        <p class="text-base md:text-lg font-base text-opacity-80">Siempre puedes explorar nuevas
                            experiencias</p>
                    </article>
                </div>
            @else
                <div class="w-full grid grid-cols-1 lg:grid-cols-2  gap-8 py-10 ">
                    @foreach ($habitacion->resenas->take(4) as $resena)
                        <div
                            class="flex items-center flex-col gap-y-4 p-8 bg-[#1ec1b1] max-w-80 min-h-80 rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[90px] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] animate-fadeInOpacity">
                            <p class="text-white text-sm md:text-base font-normal mt-6 mb-2">
                                {{ $resena['descripcion'] }}
                            </p>

                            <div class="flex items-center justify-between mt-auto w-full">
                                <span class="self-start text-white/90">{{ $resena['estrellas'] }} ⭐</span>
                                <span class="self-end text-white/90">{{ substr($resena['created_at'], 0, -8) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="w-full flex flex-col items-center px-3 md:px-20 lg:px-32 pb-48">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] font-bold mb-4">Ubicación de la habitación</h2>
        <div id="mi_mapa" class="aspect-video w-full z-10 rounded-xl"></div>
    </section>

    <footer
        class="w-full flex flex-col md:flex-row justify-between gap-4 lg:gap-12 px-3 md:px-20 bg-white border-t border-t-[#1ec1b1] fixed bottom-0 right-0 left-0 py-6 z-40">
        <div class="flex flex-col w-full max-w-3xl">
            <h3 class="text-base md:text-xl text-[#1ec1b1] font-bold truncate">{{ $habitacion->descripcion }}</h3>
            <p class="text-sm font-medium md:text-base text-[#1ec1b1]">{{ $habitacion->precio }} mes</p>
        </div>
        @if ($habitacion->estado == 'Disponible')
            <div class="flex items-center gap-4">
                <a href="{{ route('inmueble', ['id' => $habitacion->inmueble->id]) . '?habitacion=' . $habitacion->id }}"
                    class="px-6 py-1 bg-[#1ec1b1] text-white rounded-xl">Ver
                    inmueble</a>
                <button wire:click="modalArrendar"
                    class="px-6 py-1 bg-[#1ec1b1] text-white rounded-xl">Arrendar</button>
            </div>
        @else
            <div class="flex items-center gap-4">
                <a href="{{ route('inmueble', ['id' => $habitacion->inmueble->id]) . '?habitacion=' . $habitacion->id }}"
                    class="px-6 py-1 bg-[#1ec1b1] text-white rounded-xl">Ver
                    inmueble</a>
                <button
                    class="pointer-events-none px-6 py-1 bg-[#1ec1b1] opacity-60 text-white rounded-xl flex items-center gap-x-2"
                    disabled><x-icon name="o-face-frown" class="w-8 h-8" />No
                    disponible</button>
            </div>
        @endif
    </footer>

    <x-modal wire:model="OpenModalArrendar" title="Información de la habitación"
        personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        @if ($OpenModalArrendar)

            <div class="flex flex-col md:flex-row gap-4">
                <div
                    class="w-full h-full bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden flex flex-col md:flex-row">

                    <div class="relative w-full">
                        <!-- Carrusel -->
                        <div class="carousel-inner relative overflow-hidden w-full h-[70vh]">
                            <picture class="galeria flex w-full h-full">
                                @if ($habitacion)
                                    @foreach ($habitacion->galeria as $item)
                                        <img src="{{ asset('storage/' . str_replace('public/', '', $item->rutafoto)) }}"
                                            alt="room-image"
                                            class="w-0 object-cover opacity-80 hover:cursor-crosshair hover:w-full hover:opacity-100">
                                    @endforeach
                                @endif
                            </picture>
                        </div>

                        @switch($habitacion->estado)
                            @case('Disponible')
                                <div class="absolute top-2 left-2 bg-green-500 text-white px-2 py-1 rounded-full">
                                    {{ $habitacion->estado }}
                                </div>
                            @break

                            @case('No disponible')
                                <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded-full">
                                    {{ $habitacion->estado }}
                                </div>
                            @break

                            @case('En revisión')
                                <div class="absolute top-2 left-2 bg-yellow-500 text-white px-2 py-1 rounded-full">
                                    {{ $habitacion->estado }}
                                </div>
                            @break

                            @default
                        @endswitch
                    </div>
                </div>

                <!-- DATOS DE LA HABITACIÓN -->
                <div class="md:w-1/2 p-4">


                    <!-- Descripción -->
                    <h3 class="text-xl font-semibold mb-2">
                        {{ $habitacion->descripcion }}</h3>
                    <!-- Dirección -->
                    <p class=" mb-2 flex items-center">
                        <img class="w-4 h-4  mr-1" src="{{ asset('icons/item.svg') }}" alt="item-bluely">
                        <span> <strong>Dirección: </strong> {{ $habitacion->inmueble->direccion }}</span>
                    </p>

                    @foreach ($caracteristicas as $caracteriristica)
                        @foreach ($habitacion->caracteristicas as $item)
                            @if ($caracteriristica->id == $item->caracteristica_id)
                                <div class="flex items-center mb-2">
                                    <img class="w-4 h-4  mr-1" src="{{ asset('icons/item.svg') }}"
                                        alt="item-bluely">
                                    <span> <strong>{{ $caracteriristica->nombre }}: </strong>
                                        {{ $item->descripcion }}</span>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                    <!-- Habitaciones -->

                    <!-- Precio -->
                    <div class="flex items-center mb-4">

                        <span class="text-2xl font-bold ">
                            <p class=" mb-2 flex items-center">
                                Precio: ${{ $habitacion->precio }}
                            </p>
                        </span>
                    </div>



                    <br>
                    <div class="flex justify-around">
                        <a href="{{ route('contrato-habitacion', $id_hash) }}"
                            class="px-4 py-2 rounded text-white bg-[#1ec1b1] transition-transform hover:scale-110 inline-block text-center">
                            Arrendar
                        </a>
                        <button wire:click="OpenModalArrendar = false"
                            class="px-4 py-2 rounded text-white bg-[#1ec1b1] transition-transform hover:scale-110">Cancelar</button>
                    </div>
                </div>


            </div>
        @endif

    </x-modal>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        function initMap() {
            if (!@json($ubicaciongps)) {
                let el = document.getElementById('mi_mapa')
                el.innerHTML =
                    `<h2 class="text-xl md:text-2xl text-[#1ec1b1]">Ubicacion no disponible de momento</h2>`

                el.style.width = '100%'
                el.style.height = '150px'

                return
            }

            let ubicacion = @json($ubicaciongps);

            ubicacion = JSON.parse(ubicacion.replace(/'/g, '"'))

            let latitud = ubicacion["lat"]
            let longitud = ubicacion["lng"]

            let map = L.map('mi_mapa').setView([latitud, longitud], 12)

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map)

            L.marker([latitud, longitud]).addTo(map)
                .bindPopup('Ubicacion de la habitación')
                .openPopup()
        }

        document.addEventListener('DOMContentLoaded', function() {
            initMap()
        })
    </script>
</div>
