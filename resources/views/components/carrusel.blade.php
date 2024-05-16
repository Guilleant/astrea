<div id="default-carousel" class="relative w-full {{ $maxWidthClass }}" data-carousel="slide">
    <div
        class="relative h-56 overflow-hidden {{ $roundedClass }} md:h-96">
        @foreach ($carruselOptions as $index => $item)
            <div class="{{ $index === 0 ? 'block' : 'hidden' }} duration-700 ease-in-out" data-carousel-item>
                <img src="{{ asset($item['imagen']) }}" loading="{{ $lazyLoad }}"
                    class="absolute block w-full h-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                    alt="...">
                <div class="absolute bottom-0 left-0 right-0 px-4 py-2 bg-black bg-opacity-50 text-white">
                    <h3 class="text-lg font-semibold sm:text-xl">{{ $item['title'] }}</h3>
                    <p class="text-xs sm:text-sm truncate mb-2">{{ $item['paragraph'] }}</p>
                    <x-button link="{{ $item['botonUrl'] }}"
                        class="mt-1 btn-primary btn-sm text-xs sm:text-sm">Ver más</x-button>
                </div>
            </div>
        @endforeach
    </div>
    <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
        @foreach ($carruselOptions as $index => $item)
            <button type="button" class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-gray-400' }}"
                aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ (int) $index + 1 }}"
                data-carousel-slide-to="{{ $index }}"></button>
        @endforeach
    </div>
    <div class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
        data-carousel-prev>
        <span
            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
            <svg class="w-3 h-3 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 1 1 5l4 4" />
            </svg>
            <span class="sr-only">Previous</span>
        </span>
    </div>
    <div class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
        data-carousel-next>
        <span
            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
            <svg class="w-3 h-3 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m1 9 4-4-4-4" />
            </svg>
            <span class="sr-only">Next</span>
        </span>
    </div>
</div>
