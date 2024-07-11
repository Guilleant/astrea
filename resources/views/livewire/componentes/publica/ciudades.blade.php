<div>

    <header class="relative w-full  lg:mb-20 flex flex-col items-center">

        <img class="aspect-video object-cover max-h-[480px] w-full sm:rounded-bl-[40px] md:rounded-bl-[90px] lg:rounded-bl-[180px]"
            src="{{ asset('storage/img/habitaciones/sala-colores.jpg') }}"
            alt="salón de una casa con una mesa y varias sillas">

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


    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 pb-20 lg:pb-32">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mb-4 font-bold animate-fadeInDown">
            Nuestros mejores espacios
        </h2>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/70 font-base mb-8 animate-fadeInDown">
            Descubre nuestros colivings mejor valorados por nuestros clientes, rankeados usando sistema de
            valoración.
        </p>

     
        @if ($ciudadSeleccionada)

            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">

                @foreach ($habitacionesPorCiudad as $ciudad)
                 
                    <a href="{{ route('habitacion', $ciudad['hashed_id']) }}"
                        class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px] rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105"
                        style="border-radius: 0 0 90px 0">
                        @foreach ($ciudad['galerias'] as $imagen)
                            @php
                                $imagen = explode(',', $imagen);
                                $imagen = str_replace('public/', '', $imagen[0]);
                            @endphp
                        @endforeach
                        <img src="{{ asset('storage/' . $imagen) }}" class="min-h-80 rounded-md object-cover" />
                        <div class="flex px-2 w-full absolute top-2 gap-2 items-center justify-between ">
                            <h3 class="text-white text-base font-bold ">
                                {{ $ciudad['ciudad'] }}
                            </h3>
                            <div class="flex gap-2 items-center ">

                                <span class="  text-white font-bold text-xl lowercase ">
                                    {{ $ciudad['likes'] }}
                                </span>
                                <x-icon class="inline w-10 h-10 " name="o-heart" style="color: red; fill:red;" />
                            </div>
                        </div>

                        <span class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                            <strong class="text-white text-base">{{ $ciudad['descripcion'] }} </strong>
                        </span>
                    </a>
                @endforeach
            </div>
        
   
  
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
                @foreach ($habitacionesPorCiudad as $ciudad)
                    <a wire:click="cuidadId('{{ $ciudad['id'] }}')"
                        class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px] rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105 cursor-pointer"
                        style="border-radius: 90px 0 90px 0">
                        <img src=" {{ asset('storage/' . str_replace('public/', '', $ciudad['imagen'])) }}"
                            class="min-h-80 rounded-md object-cover  " />
                        <span class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                            <strong class="text-white"> {{ $ciudad['ciudad_nombre'] }} </strong>
                        </span>
                    </a>
                @endforeach
            </div>

        @endif

    </section>

</div>

