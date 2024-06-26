<div>
{{--     @dd($habitacion) --}}
    @php

    $imagen = $habitacion->galeria;
    $galeria = $imagen;
    $imagen = explode(',', $imagen);
    $imagen = substr($imagen[0], 9, -1);
    $nombre = substr($habitacion->descripcion, 0, 15);
@endphp
    <header class="relative w-full overflow-hidden flex justify-center">
        <img class="aspect-video object-cover w-full max-h-[480px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]"
            src="{{ asset('storage/'. $imagen) }}"
            alt="salón de una casa con una mesa y varias sillas">

        <div class="absolute bottom-1/3 mx-3 md:mx-20 lg:mx-32">
            <h1 class="text-2xl md:text-6xl font-bold my-4 text-white/80 animate-header-text"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">{{ $habitacion->descripcion }}
            </h1>
            <p class="text-xl md:text-4xl font-bold my-4 text-white/80 animate-header-text"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">{{ $habitacion->ciudad->nombre }}</p>
        </div>
    </header>

  
    <section class="flex flex-col md:flex-row items-center bg-white md:py-12 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] w-full">
        <article class="flex flex-col gap-1 animate-fadeInUp md:w-[30%]">
            <h2 class="text-2xl md:text-4xl text-[#1ec1b1] mb-4 font-bold uppercase">
                {{ $habitacion->descripcion }}
            </h2>
    
            <p class="text-base md:text-xl text-[#1ec1b1]/80 font-base mb-4">
                {{ $habitacion->direccion }}
            </p>
            <span class="text-[#1ec1b1]/80 font-medium text-sm md:text-base">{{ $habitacion->ciudad->nombre }}</span>
            <span class="text-[#1ec1b1]/80 font-medium text-sm md:text-base">${{ $habitacion->canon }} mes</span>
        </article>
        <div id="default-carousel"
            class="relative w-full md:w-[70%] overflow-hidden rounded-tr-[40px] md:rounded-tr-[60px] lg:rounded-tr-[80px] animate-fadeInOpacity"
            data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="h-56 rounded-lg md:h-96">
                @foreach ($galeria as $imagen)              
                @php
                     $imagen = substr($imagen, 7, );
                 @endphp              
              
                     <div class="hidden duration-700 ease-in-out" data-carousel-item>
                         <img src="{{ asset('storage/'.$imagen) }}"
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

   {{--  <section
        class="flex flex-col md:flex-row items-center justify-between gap-20 py-16 px-3 md:px-20 lg:px-32 mt-32 bg-white rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px] animate-fadeInUp">
        <div class="flex flex-col md:flex-row self-start md:self-auto items-center gap-x-4">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQB8zFRw2nmxcuH70PPqD-OHsxj6SRqVw9QYw&s"
                alt="foto de perfil de maria luisa gonzales" class="rounded-full size-12 mb-auto overflow-hidden">
            <div class="animate-fadeInScale">
                <h2 class="text-xl md:text-2xl text-[#1ec1b1] mb-2 font-bold">
                    Arrendatario: Maria Luisa Gonzales
                </h2>
                <p class="text-sm md:text-lg text-[#1ec1b1] font-base">
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores animi eos cumque.
                </p>
            </div>
        </div>
        <button
            class="py-2 px-4 text-white bg-[#1ec1b1] rounded-md self-end animate-fadeInUp transtion hover:scale-105 hover:brightness-105">Contactar</button>
    </section> --}}

    <section
        class="flex flex-col md:flex-row items-center justify-between gap-10 md:gap-20 py-16 px-3 md:px-20 lg:px-32 mb-20 lg:mb-48 bg-[#1ec1b1]">
        <div class="animate-fadeInUp">
            <h2 class="text-xl md:text-2xl text-white mb-4 font-bold">
                Destacada entre nomadas digitales
            </h2>
            <p class="text-sm md:text-lg text-white/80 font-base mb-4">
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolores animi eos cumque.
            </p>
        </div>
@php
    $resenas = $habitacion['resenas'];
    $total = 0;
    $numresenas = 0;
    foreach ($resenas as $resena) {
        $total += $resena['estrellas'];
        $numresenas++;
    }
    $promedio = $total / count($resenas);
@endphp
        <article class="border rounded-xl min-w-72 flex flex-col items-center bg-white px-6 py-8 animate-fadeInOpacity">
            <div class="flex items-center p-4 text-[#1ec1b1] m-auto">
                <span class="text-lg md:text-xl border border-y-0 border-l-0 border-r-[#1ec1b1]/80 pr-4 h-full"> {{ $numresenas }}
                    reseñas</span>
                <span class="text-lg md:text-xl pl-4">{{  number_format($promedio, 1, '.', '') }} <x-icon class="-mt-1" name="o-star" /></span>
            </div>
        </article>
    </section>

    <section class="relative flex items-center gap-8 px-6 lg:px-32 mb-20 lg:mb-48 h-80">
        <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
            style="background-image: url('{{ asset('storage/'. $imagen) }}');">

            <div class="w-full h-full absolute -bottom-24 animate-fadeInUp">
                <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-1 md:-mb-2 md:text-8xl font-bold text-white">
                    Caracteristicas
                </h2>

                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 items-center gap-x-4  py-6 w-full h-full bg-[#1ec1b1] text-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
                    <p class="text-sm md:text-base text-center py-2">3 habitaciones</p>

                    <p class="text-sm md:text-base text-center py-2">2 baños</p>

                    <p class="text-sm md:text-base text-center py-2">Parqueadero cercano</p>

                    <p class="text-sm md:text-base text-center py-2">Fibra optica simetrica</p>

                    <p class="text-sm md:text-base text-center py-2">Cocina moderna</p>
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-col gap-y-0 items-center gap-8 mt-56 md:mt-80">
        <h2 class="text-4xl md:text-8xl font-bold -mb-1 md:-mb-2 text-[#1ec1b1] self-end px-3 md:px-20 lg:px-32">
            Valoraciones
        </h2>

        <div
            class="w-full grid grid-cols-1 md:grid-cols-2 gap-8 px-6 py-10 md:p-20 lg:px-32 bg-white rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">
           @foreach ($habitacion['resenas'] as $resena)
         
                <div
                    class="flex flex-col items-center gap-1 border py-10 px-12 bg-[#1ec1b1] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[80px] animate-fadeInUp">
                    <div class="flex items-center self-start gap-x-2 text-white">
                        <span class="text-sm md:text-lg">
                            {{ $resena['estrellas'] }}<x-icon name="o-star" class="-mt-1" />
                        </span>

                        <span>-</span>

                        <span class="text-xs md:text-sm">{{ $resena['created_at'] }}</span>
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
    </section>
</div>
