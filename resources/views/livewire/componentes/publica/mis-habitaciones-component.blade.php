<div>
    <section class="flex flex-col mx-3 md:mx-20 lg:mx-32 pt-24">
        <header class="flex flex-col md:flex-row items-center md:justify-between mt-4 md:mt-8 mb-6">
            <h2 class="text-xl md:text-4xl font-bold text-[#1ec1b1] mb-2 md:mb-0">Habitaciones arrendadas</h2>
            <div class="flex items-center gap-4">
                <input wire:model.live.debounce="search"
                    class="flex h-10 w-full bg-background text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 px-4 py-2 border border-[#1ec1b1] rounded-md focus:outline-none focus:ring-2 focus:ring-[#1ec1b1]"
                    placeholder="Buscar habitación..." type="text" />

                <select wire:model.live.debounce="numItemsHabitaciones"
                    {{ $habitaciones->count() == 0 ? 'disabled' : '' }} @class([
                        'w-20 bg-white border border-[#1ec1b1] text-[#1ec1b1] text-sm rounded-lg focus:ring-[#1ec1b1] focus:border-[#1ec1b1] block p-2.5',
                        'opacity-50 cursor-not-allowed' => $habitaciones->count() == 0,
                    ])>
                    @foreach ($items as $item)
                        <option class="rounded-md" value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </header>

        <ul class="flex flex-col">
            @forelse ($habitaciones as $item)
                <li wire:click="openModalHabitacion({{ $item->id }})"
                    class="bg-white shadow-md flex items-center justify-between p-4 transition-colors hover:bg-gray-300 cursor-pointer @if ($loop->first) rounded-t-lg @endif
                    @if ($loop->last) rounded-b-lg @else border-b-2 border-gray-400 @endif">
                    <h3 class="text-base md:text-xl font-normal text-[#1ec1b1]">{{ $item->descripcion }}</h3>

                    <button wire:click.stop="openModalResena({{ $item->id }})" @class([
                        'bg-[#1ec1b1] text-white justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 border border-input bg-background h-10 px-4 py-2 flex items-center',
                        'hover:bg-accent hover:text-accent-foreground' => !$this->hasReview(
                            $item->id),
                        'opacity-50 cursor-not-allowed' => $this->hasReview($item->id),
                    ])
                        @disabled($this->hasReview($item->id))>
                        <span class="mr-2">{{ $this->hasReview($item->id) ? 'Reseñado' : 'Reseñar' }}</span>
                        @if (!$this->hasReview($item->id))
                            <x-icon name="o-arrow-right" class="w-4 h-4" />
                        @endif
                    </button>
                </li>
            @empty
                <li class="flex flex-col bg-white p-4 rounded-lg">
                    <h3 class="text-base font-bold text-[#1ec1b1]">Sin resultados</h3>
                    <p class="text-xs md:text-base text-[#1ec1b1]">No se encontraron registros de habitaciones</p>
                </li>
            @endforelse
        </ul>
    </section>

    <section class="flex flex-col mx-3 md:mx-20 lg:mx-32 py-24">
        <header class="flex flex-col md:flex-row items-center md:justify-between mt-4 md:mt-8 mb-6">
            <h2 class="text-xl md:text-4xl font-bold text-[#1ec1b1] mb-2 md:mb-0">Reseñas dadas</h2>
            <div class="flex items-center gap-4">
                <input wire:model.live.debounce="searchResena"
                    class="flex h-10 w-full bg-background text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 px-4 py-2 border border-[#1ec1b1] rounded-md focus:outline-none focus:ring-2 focus:ring-[#1ec1b1]"
                    placeholder="Buscar reseña..." type="text" />

                <select wire:model.live.debounce="numItemsResenas" {{ $resenas->count() == 0 ? 'disabled' : '' }}
                    @class([
                        'w-20 bg-white border border-[#1ec1b1] text-[#1ec1b1] text-sm rounded-lg focus:ring-[#1ec1b1] focus:border-[#1ec1b1] block p-2.5',
                        'opacity-50 cursor-not-allowed' => $resenas->count() == 0,
                    ])>
                    @foreach ($items as $item)
                        <option class="rounded-md" value="{{ $item['id'] }}">{{ $item['name'] }}</option>
                    @endforeach
                </select>
            </div>
        </header>

        <ul class="flex flex-col">
            @forelse ($resenas as $item)
                <li @class([
                    'bg-white flex flex-col md:flex-row items-center justify-between gap-x-2 md:gap-x-4 p-4 transition-colors hover:bg-gray-300 border-b-2 border-gray-400',
                    'rounded-t-lg' => $loop->first,
                    'rounded-b-lg border-none' => $loop->last,
                ])>
                    <div class="flex gap-x-4 justify-between">
                        <h3 class="max-w-xl text-base md:text-xl font-normal text-[#1ec1b1]">{{ $item->descripcion }}
                        </h3>
                        <span
                            class="mb-auto mt-1 text-xs md:text-base text-[#1ec1b1] flex items-center gap-x-1">{{ $item->estrellas }}
                            <x-icon name="o-star" />
                        </span>
                    </div>

                    <div class="w-full md:w-auto p-2 flex items-center justify-end gap-x-3 mt-4 md:mt-0">
                        <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-red-500 self-end md:self-center" tooltip="Eliminar"
                            wire:loading.attr="disabled" />

                        <button wire:click.stop="openModalResena({{ $item->id }}, true)"
                            class="mt-auto md:mt-0 bg-[#1ec1b1] text-white justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 flex items-center">
                            <span class="mr-2">Editar</span>
                            <x-icon name="o-arrow-right" class="w-4 h-4" />
                        </button>
                    </div>
                </li>
            @empty
                <li class="flex flex-col bg-white p-4 rounded-lg">
                    <h3 class="text-lg font-bold text-[#1ec1b1]">Sin registro de reseñas</h3>
                    <p class="text-sm md:text-base text-[#1ec1b1]">No se han encontrado registros de reseñas
                    </p>
                </li>
            @endforelse
        </ul>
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
                            <div class="galeria flex w-full h-full">
                                @if ($habitacionSeleccionada->galeria->count() > 0)
                                    @foreach ($habitacionSeleccionada->galeria as $item)
                                        <img src="{{ asset('storage/' . $item->rutafoto) }}" alt="room-image"
                                            class="w-0 object-cover opacity-80 hover:cursor-crosshair hover:w-full hover:opacity-100">
                                    @endforeach
                                @else
                                    <img src="{{ asset('img/habitacion/default.avif') }}" alt="imagen por defecto"
                                        class="w-full h-full object-cover">
                                @endif
                            </div>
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

                    <button wire:click="modalHabitacion = false"
                        class="w-full px-4 py-2 rounded text-white bg-[#1ec1b1] transition-transform hover:scale-110">Cerrar</button>
                </div>

            </div>
        @endif
    </x-modal>

    <x-modal wire:model="modalResena" title="Agrega una reseña" class="backdrop-blur" box-class="bg-[#1ec1b1]">
        <x-form wire:submit="confirmarResena">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="col-span-2">
                    <x-select label="Habitacion" :options="$habitacionOptions" wire:model="form.habitacion_id" disabled />
                </div>
                <div class="col-span-2">
                    <x-textarea label="Descripción" wire:model="form.descripcion" rows="3" inline />
                </div>
                <div class="col-span-2 md:col-span-1">
                    <x-input inline label="Estrellas" wire:model="form.estrellas" />
                </div>
                <div class="col-span-2 md:col-span-1">
                    <x-select inline label="Autor de reseña" :options="$propietarioarrendatarioOptions"
                        wire:model="form.propietarioarrendatario_id" disabled />
                </div>
            </div>

            <x-slot:actions>
                <x-button label="Cancelar" @click="$wire.cancelResena()" wire:loading.attr="disabled" />
                <button wire:loading.attr="disabled" type="submit"
                    class="px-4 py-2 bg-[#1ec1b1] text-white rounded-md transition-all hover:brightness-90">
                    Confirmar
                </button>
            </x-slot:actions>
        </x-form>
    </x-modal>

    <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" wire:loading.attr="disabled" />
            <x-button label="Confirmar" class="btn-ghost bg-error" wire:loading.attr="disabled"
                @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>
</div>
