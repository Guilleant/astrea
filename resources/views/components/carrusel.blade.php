<div id="default-carousel" class="relative w-full {{ $maxWidthClass }}" data-carousel="slide">
    <div class="relative h-56 overflow-hidden {{ $roundedClass }} md:h-96">
        @foreach ($carruselOptions as $index => $item)
            <div class="{{ $index === 0 ? 'block' : 'hidden' }} duration-700 ease-in-out" data-carousel-item>
                <img src="{{ asset($item['imagen']) }}" loading="{{ $lazyLoad }}"
                    class="absolute block w-full h-full object-cover -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                    alt="{{ $item['alt'] ?? 'imagen #' . $index . ' del carrusel' }}">

                @if ($item['informacion'])
                    <div class="absolute bottom-0 left-0 right-0 px-4 md:px-16 pt-1 pb-6 bg-opacity-50 bg-black/50">
                        <div class="text-white p-2">
                            <h3 class="text-lg md:text-2xl font-bold">{{ $item['informacion']['nombre'] }}</h3>
                            <p class="text-sm md:text-base">{{ $item['informacion']['descripcion'] }}</p>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
        @foreach ($carruselOptions as $index => $item)
            <button type="button" class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-white/50' }}"
                aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ (int) $index + 1 }}"
                data-carousel-slide-to="{{ $index }}"></button>
        @endforeach
    </div>
    <div class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
        data-carousel-prev>
        <span
            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-[#1ec1b1] group-focus:outline-none">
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
            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-[#1ec1b1] group-focus:outline-none">
            <svg class="w-3 h-3 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 9 4-4-4-4" />
            </svg>
            <span class="sr-only">Next</span>
        </span>
    </div>
</div>
