<div>
    <header class="w-full h-[260px] md:h-[480px] mb-20 md:mb-40 flex flex-col items-center relative">
        <img class="aspect-video h-[260px] md:h-[480px] object-cover w-full rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]"
            src="{{ asset('storage/img/habitaciones/sala-colores.jpg') }}"
            alt="salón de una casa con una mesa y varias sillas">

        <p style="filter: drop-shadow(0px 4px 4px rgba(0, 0, 0, 0.25));"
            class="w-full text-[#1ec1b1] text-xl md:text-4xl lg:text-6xl font-bold absolute bottom-12 md:bottom-32 px-3 md:px-20 lg:px-32 animate-header-text">
            Encuentra tu espacio ideal en la ciudad que más te guste con Bluely
        </p>
    </header>


    <section class="flex flex-col mx-3 md:mx-20 lg:mx-32 pb-20 lg:pb-32">
        <header class="flex items-center justify-between mb-4 animate-fadeInDown">
            <h2 class="text-xl md:text-4xl text-[#1ec1b1] font-bold">
                Descubre las ciudades en las que estamos presentes
            </h2>
            <button wire:click="updateModalFiltros(true)"
                class="py-2 px-4 bg-[#1ec1b1] text-white rounded-md transition-transform hover:scale-110">Filtros</button>
        </header>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/70 font-base mb-12 animate-fadeInDown">
            Disfruta de la comodidad de nuestras habitaciones en las ciudades más importantes de Colombia, con la
            mejor
            calidad y precio
        </p>

        @if ($listaCiudades->count() > 0)
            <article class="flex flex-col items-center">
                @foreach ($listaCiudades as $item)
                    <header class="col-span-3 flex items-center gap-x-10 mb-2 md:mb-6 self-start">
                        <h3 class="text-[#1ec1b1] text-3xl md:text-6xl font-bold ">
                            {{ $item['ciudad']->nombre_municipio }}
                        </h3>
                        <a href="{{ route('ciudad', $item['ciudad']->id) }}"
                            class="py-2 px-4 bg-[#1ec1b1] text-white text-sm md:text-base my-auto min-w-min rounded-md transition-transform hover:scale-110">Ver
                            mas</a>
                    </header>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10 mb-20">
                        @foreach ($item['habitaciones'] as $habitacion)
                            <a href="{{ route('habitacion', $habitacion['id']) }}"
                                class="bg-white max-w-screen-sm rounded-tr-[60px] md:rounded-tr-[90px] lg:rounded-tr-[120px] overflow-hidden transition-transform hover:scale-105 animate-fadeInOpacity">
                                @if ($habitacion['galeria']->count() > 0)
                                    <img src="{{ asset('storage/' . str_replace('public/', '', $habitacion['galeria'][0]->rutafoto)) }}"
                                        alt="{{ $habitacion['galeria'][0]->retribucion }}"
                                        class="object-cover relative">
                                    <span class="absolute top-2 left-4 flex items-center gap-x-1 z-20">
                                        <strong class="text-[#1ec1b1] text-xl">{{ $habitacion['likes'] ?? 0 }}</strong>
                                        <x-icon class="w-6 h-6 text-[#1ec1b1] font-bold" name="o-heart" />
                                    </span>
                                @else
                                    <div class="relative">
                                        <img src="{{ asset('img/habitacion/default.avif') }}"
                                            alt="sala con sofa y piso de madera y mucha iluminación"
                                            class="overflow-hidden object-cover">
                                        <div class="absolute top-2 left-4 flex items-center gap-x-2">
                                            <span class="flex items-center gap-x-1 z-20">
                                                <strong
                                                    class="text-[#1ec1b1] text-xl">{{ $habitacion['likes'] }}</strong>
                                                <x-icon class="w-6 h-6 text-[#1ec1b1] font-bold" name="o-heart" />
                                            </span>
                                            <span class="text-opacity-60 font-extralight text-xs">Imagen
                                                por
                                                defecto</span>
                                        </div>
                                    </div>
                                @endif

                                <h5 class="text-[#1ec1b1] pt-4 pb-2 px-4 text-base md:text-xl">
                                    {{ $habitacion['descripcion'] }}
                                </h5>
                                <p class="text-[#1ec1b1] text-opacity-80 pb-2 px-4 text-sm md:text-base">
                                    {{ $habitacion['precio'] ?? 'Sin precio aún ;(' }}</p>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </article>
        @else
            <article
                class="bg-[#1ec1b1] text-white w-[90%] max-w-screen-sm min-h-40 self-start rounded-xl p-4 animate-fadeInUp">
                <h3 class="text-2xl md:text-4xl font-bold mb-1">Sin habitaciones disponibles</h3>
                <p class="text-base md:text-lg font-base text-opacity-80">Siempre puedes explorar nuevas
                    experiencias</p>
            </article>
        @endif

    </section>

    <x-modal wire:model="modalFiltros" title="Información de la habitación" personalWidth="{{ $personalWidth }}">
        <x-form wire:submit="aplicarFiltros">
            <x-choices-offline label="Ciudad" wire:model.live="ciudadSeleccionada" :options="$optionsCiudades" single
                searchable />

            <x-slot:actions>
                <x-button type="submit" icon="o-funnel"
                    class="bg-[#1ec1b1] text-white font-medium rounded-md py-2 px-3 hover:scale-105 transition-transform">
                    Aplicar
                </x-button>
                <x-button wire:click="updateModalFiltros" icon="o-x-mark"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-md py-2 px-3 hover:scale-105 transition-transform">
                    Cancelar
                </x-button>
            </x-slot:actions>
        </x-form>
    </x-modal>
</div>
