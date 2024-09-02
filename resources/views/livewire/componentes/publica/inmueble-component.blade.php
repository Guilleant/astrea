<div>
    <section class="flex flex-col bg-gray-200 py-32">

        <h2 class="text-4xl md:text-7xl font-bold text-[#1ec1b1] px-3 md:px-20 lg:px-32 -mb-2">Inmueble en
            {{ $inmueble->ciudad->nombre_municipio }}</h2>

        <div
            class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 lg:gap-10 w-full px-3 md:px-20 lg:px-32 bg-white py-12 md:py-16 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
            <img src="{{ $imagen ? asset('storage/' . str_replace('public/', '', $imagen)) : asset('img/habitacion/default.avif') }}"
                class="w-full max-w-xl aspect-video rounded-lg" alt="imagen del inmueble">

            <div class="flex flex-col lg:w-1/2 h-full mb-auto">
                <h3 class="text-[#1ec1b1] text-xl md:text-2xl font-bold">{{ $inmueble->descripcion }}</h3>

                <div class="flex flex-col md:flex-row md:items-center justify-between mb-4 md:gap-10">
                    <span class="text-[#1ec1b1] font-normal text-opacity-80">{{ $inmueble->direccion }}</span>
                    @if ($inmueble->categoria)
                        <span
                            class="bg-[#1ec1b1] mr-auto text-white text-xs font-medium me-2 px-2.5 py-0.5 rounded">{{ $inmueble->categoria->nombre }}</span>
                    @endif
                </div>

                <p class="text-[#1ec1b1] text-sm md:text-base font-normal mb-3"><strong>Matricula inmobiliaria:</strong>
                    {{ $inmueble->matriculainmobiliaria }}</p>

                @forelse ($caracteristicas as $item)
                    <article class="flex items-center gap-x-1 mb-2">
                        <img class="w-4 h-4 text-[#1ec1b1]" src="{{ asset('icons/item.svg') }}" alt="item-bluely">
                        <div class="text-[#1ec1b1] flex items-center gap-x-1">
                            <p class="font-normal"><strong>{{ $item->caracteristica->nombre }}:</strong></p>
                            <p class="font-normal text-opacity-80">{{ $item->descripcion }}</p>
                        </div>
                    </article>
                @empty
                    <article class="mb-4">
                        <h5 class="text-[#1ec1b1]">No hay caracteristicas</h5>
                    </article>
                @endforelse


                <div class="flex flex-col gap-4 px-4 mr-auto md:px-0 lg:mr-0">
                    <button
                        class="bg-[#1ec1b1] py-2 px-4 text-white rounded-md transition-transform hover:scale-105 {{ $caracteristicas->count() == 0 ? 'bg-opacity-60 text-opacity-60 pointer-events-none' : '' }}"
                        {{ $caracteristicas->count() == 0 ? 'disabled' : '' }} @click="$wire.abrirModal()">Ver
                        resumen</button>

                    <button onclick="volver()"
                        class="bg-[#1ec1b1] py-2 px-4 text-white text-center rounded-md transition-transform hover:scale-105">
                        Volver</button>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full flex flex-col items-center px-3 md:px-20 lg:px-32 pb-20">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] font-bold mb-4">Ubicación del inmueble</h2>
        <div id="mi_mapa" class="aspect-video w-full z-10 rounded-xl"></div>
    </section>

    <x-modal wire:model="openmodalinmueble" title="Informacion general del inmueble" class="backdrop-blur w-full"
        personalWidth="{{ $personalWidth }}">

        @if ($openmodalinmueble)
            <div class="flex flex-col md:flex-row gap-4">
                <div
                    class="w-full h-full bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden flex flex-col md:flex-row gap-4 p-4">

                    <!-- Carrusel -->
                    <div class="carousel-inner relative overflow-hidden w-full h-[70vh]">
                        <picture class="galeria flex w-full h-full">
                            @if ($inmueble)
                                <img src="{{ asset('storage/' . str_replace('public/', '', $imagen)) }}"
                                    alt="room-image"
                                    class="w-0 object-cover opacity-80 rounded-md hover:cursor-crosshair hover:w-full hover:opacity-100">
                            @endif
                        </picture>
                    </div>

                    <div class="md:w-1/2 p-4">
                        <h3 class="text-xl md:text-2xl font-bold">Inmueble en
                            {{ $inmueble->ciudad->nombre_municipio }}</h3>

                        <p class="font-normal text-opacity-80 mb-4">
                            {{ $inmueble->direccion }}</p>

                        {{-- caracteristicas del inmueble --}}
                        @forelse ($inmueble->caracteristicas as $item)
                            <div class="flex items-center mb-2">
                                <img class="w-4 h-4 text-gray-500 dark:text-gray-200 mr-1"
                                    src="{{ asset('icons/item.svg') }}" alt="item-bluely">
                                <strong>{{ $item->caracteristica->nombre }}: </strong>
                                <span class="font-normal">{{ $item->descripcion }}</span>
                            </div>
                        @empty
                            <h5 class="font-bold text-xl md:text-2xl">No hay caracteristicas</h5>
                        @endforelse

                        <x-button label="Cerrar" @click="$wire.cancelDelete()" wire:loading.attr="disabled" />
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
                .bindPopup('Ubicacion del inmueble')
                .openPopup()
        }

        function volver() {
            const urlParams = new URLSearchParams(window.location.search);
            const habitacionId = urlParams.get('habitacion');

            if (habitacionId) {
                const baseUrl = location.origin;
                window.location.href = `${baseUrl}/habitacion/${habitacionId}`;
            } else {
                window.location.href = '/';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            initMap()
        })
    </script>
</div>
