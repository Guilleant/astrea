<div>
    <div class="m-6 md:m-24 flex flex-col md:flex-row gap-y-10 md:gap-x-10">
        @foreach ($planes as $item)
            <div
                class="bg-white rounded-lg overflow-hidden shadow-lg transition-transform transform hover:scale-105 w-full md:w-1/3 shrink-0">
                <div class="p-1 bg-green-200"></div>
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">{{ $item->nombre }}</h2>
                    <p class="text-gray-600 mb-6 text-ellipsis">{{ $item->descripcion }}</p>
                    <p class="text-xl font-bold text-gray-800">Por 15 días</p>
                    <p class="text-4xl font-bold text-gray-800 mb-6">
                        ${{ number_format($item->valor15dias, 0, ',', '.') }}
                    </p>
                    <p class="text-xl font-bold text-gray-800">Por mes</p>
                    <p class="text-4xl font-bold text-gray-800 mb-6">
                        ${{ number_format($item->valor30dias, 0, ',', '.') }}
                    </p>
                    <ul class="text-sm text-gray-600 mb-6">
                        <li class="mb-2 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke="currentColor"
                                fill="none" class="w-4 h-4 mr-2 text-green-500">
                                <path d="M5 13l4 4L19 7" stroke-width="2" stroke-linejoin="round"
                                    stroke-linecap="round">
                                </path>
                            </svg>
                            @if ($item->valor30dias == 0)
                                Pautar gratis por una vez
                            @else
                                Pagar por pautar
                            @endif
                        </li>
                    </ul>
                </div>
                <div class="p-4">
                    <button
                        class="w-full bg-green-500 text-white rounded-full px-4 py-2 hover:bg-green-700 focus:outline-none focus:shadow-outline-green active:bg-green-800">
                        Contratar Plan
                    </button>
                </div>
            </div>
        @endforeach

    </div>
</div>
