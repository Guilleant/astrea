<div id="accordion-open" data-accordion="open" class="w-full">
    @foreach ($preguntasFrequentes as $key => $pregunta)
        <h2 id="accordion-open-heading-{{ $key }}">
            <button type="button"
                class="flex items-center justify-between w-full p-5 font-bold rtl:text-right border bg-white active:bg-white border-[#1EC1B1] hover:bg-gray-100 gap-3 dark:bg-white {{ $loop->first ? 'rounded-t-xl' : '' }}"
                data-accordion-target="#accordion-open-body-{{ $key }}" aria-expanded="false"
                aria-controls="accordion-open-body-{{ $key }}">
                <span class="flex items-center text-[#1EC1B1]"><svg class="w-5 h-5 me-2 shrink-0" fill="currentColor"
                        viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z"
                            clip-rule="evenodd"></path>
                    </svg>{{ $pregunta['title'] }}</span>
                <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0 text-[#1EC1B1]" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5 5 1 1 5" />
                </svg>
            </button>
        </h2>
        <div id="accordion-open-body-{{ $key }}" class="hidden"
            aria-labelledby="accordion-open-heading-{{ $key }}">
            <div
                class="p-5 border border-b-1 {{ $loop->last ? 'rounded-b-xl' : '' }} border-gray-200 bg-gray-100">
                <p class="mb-2 opacity-90 text-[#1EC1B1]">{{ $pregunta['paragraph'] }}</p>
            </div>
        </div>
    @endforeach
</div>
