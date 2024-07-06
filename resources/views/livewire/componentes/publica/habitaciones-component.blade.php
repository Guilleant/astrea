<div class="w-full">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- HEADER -->
    <x-header title="Habitaciones" separator progress-indicator>

        <x-slot:middle class="!justify-end">
            <div class="flex flex-col gap-4 sm:flex-row justify-end">
                <div>
                    <x-input placeholder="Buscar..." wire:model.live.debounce="search" clearable
                        icon="o-magnifying-glass" />
                </div>

                <div>
                    <x-select label="" :options="$items" wire:model.live.debounce="numItems" />
                </div>

            </div>
        </x-slot:middle>
        <x-slot:actions>
            <x-button label="Filtrar" @click="$wire.drawer = true" responsive icon="o-funnel" />
        </x-slot:actions>
    </x-header>

    <!-- TABLE  -->
    <div class="content w-full">


        <x-card>
            <x-button label="Nuevo" icon="o-document-plus" class="btn-primary"
                @click="$wire.openModalAddHabitacion()" />

            <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>

                @scope('actions', $item)
                    <div class="flex justify-items-end">
                        <x-button icon="o-eye" @click="$wire.openModalVer({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-blue-500" />
                        <x-button icon="o-pencil-square" @click="$wire.edit({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-green-500" />
                        {{-- <x-button icon="o-document-minus" @click="window.location.href='{{ route('pdf', $item['id']) }}'"
                            class="btn-ghost btn-sm text-blue-800" /> 
                        <x-button icon="o-squares-plus" @click="$wire.openModalAddHabitacion({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-blue-800" /> --}}

                        <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-red-500" />
                    </div>
                @endscope
            </x-table>

        </x-card>

    </div>


    {{-- ---------------------------------------------  INICIO MODAL ADD HABITACION ---------------------------------------------------------- --}}

    <x-modal wire:model="openmodaladdhabitacion" personalWidth="{{ $personalWidth }}" class="backdrop-blur">


        <div class="flex justify-center items-center">

            <div class="w-full max-w-3xl">


                <div class="grid">

                    <div class="grid-1">
                        @if ($step == 1)


                            <x-form wire:submit="infoHabitacion">

                                <h2 class="text-2xl font-semibold mb-6">
                                    {{ $idEdit ? 'Editar' : 'Agregar' }} habitación al inmueble
                                </h2>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 ">


                                    <div class="col-span-2">
                                        <x-select label="Inmueble" :options="$inmueble" wire:model="inmueble_id" />
                                    </div>


                                    <div class="col-span-2">
                                        <x-textarea label="Descripción de la habitación"
                                            wire:model="descripcionHabitacion" placeholder="" hint=""
                                            rows="2" inline />
                                    </div>

                                    <x-input label="Precio" wire:model="precio" />
                                    @foreach ($caracteristicas as $caracteristica)
                                        <x-input label="{{ $caracteristica->nombre }}"
                                            wire:model="caracteristicasHabitacion.{{ $caracteristica->id }}"
                                            placeholder="{{ $idEdit ? $data->caracteristicas->firstWhere('id', $caracteristica->id)->pivot->descripcion ?? '' : '' }}" />
                                    @endforeach
                                </div>
                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Siguiente" type="submit" />
                                </x-slot:actions>
                            </x-form>
                        @endif
                        @if ($step == 2)
                            <h2 class="text-2xl font-semibold mb-6">Galería de imágenes</h2>

                            <x-form wire:submit.prevent="guardarFotos">
                                <div class="grid grid-cols-1 gap-6 mb-6">
                                    <input type="file" wire:model="imagenes" multiple>
                                    @error('imagenes.*')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                    <div
                                        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mt-4">
                                        @foreach ($galeria as $index => $image)
                                            <div class="flex flex-col items-center">
                                                @if ($image instanceof \Illuminate\Http\UploadedFile)
                                                    <img src="{{ $image->temporaryUrl() }}" alt="Image Preview"
                                                        class="w-full h-40 object-cover rounded">
                                                @else
                                                    <img src="{{ Storage::url($image) }}" alt="Stored Image"
                                                        class="w-full h-40 object-cover rounded">
                                                @endif
                                                <button type="button" wire:click="removeImage({{ $index }})"
                                                    class="mt-2 bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded text-sm">
                                                    Eliminar
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-secondary bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Anterior" wire:click="prev" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="{{ $idEdit ? 'Guardar cambios' : 'Siguiente' }}" type="submit" />
                                </x-slot:actions>
                            </x-form>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </x-modal>
    {{-- ---------------------------------------------  FIN MODAL ADD HABITACION ---------------------------------------------------------- --}}

    <x-modal wire:model="openmodalVer" title="Información de la habitación" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        @if ($openmodalVer)

            <div class="flex md:grid-cols-2 gap-4">
                <div class="w-full bg-white dark:bg-gray-800 rounded-lg overflow-hidden flex flex-col md:flex-row">
                    <div class="relative w-full">

                        <div class="w-full">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- HEADER -->
    <x-header title="Habitaciones" separator progress-indicator>

        <x-slot:middle class="!justify-end">
            <div class="flex flex-col gap-4 sm:flex-row justify-end">
                <div>
                    <x-input placeholder="Buscar..." wire:model.live.debounce="search" clearable
                        icon="o-magnifying-glass" />
                </div>

                <div>
                    <x-select label="" :options="$items" wire:model.live.debounce="numItems" />
                </div>

            </div>
        </x-slot:middle>
        <x-slot:actions>
            <x-button label="Filtrar" @click="$wire.drawer = true" responsive icon="o-funnel" />
        </x-slot:actions>
    </x-header>

    <!-- TABLE  -->
    <div class="content w-full">


        <x-card>
            <x-button label="Nuevo" icon="o-document-plus" class="btn-primary"
                @click="$wire.openModalAddHabitacion()" />

            <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>

                @scope('actions', $item)
                    <div class="flex justify-items-end">
                        <x-button icon="o-eye" @click="$wire.openModalVer({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-blue-500" />
                        <x-button icon="o-pencil-square" @click="$wire.edit({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-green-500" />
                        {{-- <x-button icon="o-document-minus" @click="window.location.href='{{ route('pdf', $item['id']) }}'"
                            class="btn-ghost btn-sm text-blue-800" /> 
                        <x-button icon="o-squares-plus" @click="$wire.openModalAddHabitacion({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-blue-800" /> --}}

                        <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-red-500" />
                    </div>
                @endscope
            </x-table>

        </x-card>

    </div>


    {{-- ---------------------------------------------  INICIO MODAL ADD HABITACION ---------------------------------------------------------- --}}

    <x-modal wire:model="openmodaladdhabitacion" personalWidth="{{ $personalWidth }}" class="backdrop-blur">


        <div class="flex justify-center items-center">

            <div class="w-full max-w-3xl">


                <div class="grid">

                    <div class="grid-1">
                        @if ($step == 1)


                            <x-form wire:submit="infoHabitacion">

                                <h2 class="text-2xl font-semibold mb-6">
                                    {{ $idEdit ? 'Editar' : 'Agregar' }} habitación al inmueble
                                </h2>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 ">


                                    <div class="col-span-2">
                                        <x-select label="Inmueble" :options="$inmueble" wire:model="inmueble_id" />
                                    </div>


                                    <div class="col-span-2">
                                        <x-textarea label="Descripción de la habitación"
                                            wire:model="descripcionHabitacion" placeholder="" hint=""
                                            rows="2" inline />
                                    </div>

                                    <x-input label="Precio" wire:model="precio" />
                                    @foreach ($caracteristicas as $caracteristica)
                                        <x-input label="{{ $caracteristica->nombre }}"
                                            wire:model="caracteristicasHabitacion.{{ $caracteristica->id }}"
                                            placeholder="{{ $idEdit ? $data->caracteristicas->firstWhere('id', $caracteristica->id)->pivot->descripcion ?? '' : '' }}" />
                                    @endforeach
                                </div>
                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Siguiente" type="submit" />
                                </x-slot:actions>
                            </x-form>
                        @endif
                        @if ($step == 2)
                            <h2 class="text-2xl font-semibold mb-6">Galería de imágenes</h2>

                            <x-form wire:submit.prevent="guardarFotos">
                                <div class="grid grid-cols-1 gap-6 mb-6">
                                    <input type="file" wire:model="imagenes" multiple>
                                    @error('imagenes.*')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                    <div
                                        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mt-4">
                                        @foreach ($galeria as $index => $image)
                                            <div class="flex flex-col items-center">
                                                @if ($image instanceof \Illuminate\Http\UploadedFile)
                                                    <img src="{{ $image->temporaryUrl() }}" alt="Image Preview"
                                                        class="w-full h-40 object-cover rounded">
                                                @else
                                                    <img src="{{ Storage::url($image) }}" alt="Stored Image"
                                                        class="w-full h-40 object-cover rounded">
                                                @endif
                                                <button type="button" wire:click="removeImage({{ $index }})"
                                                    class="mt-2 bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded text-sm">
                                                    Eliminar
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-secondary bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Anterior" wire:click="prev" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="{{ $idEdit ? 'Guardar cambios' : 'Siguiente' }}" type="submit" />
                                </x-slot:actions>
                            </x-form>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </x-modal>
    {{-- ---------------------------------------------  FIN MODAL ADD HABITACION ---------------------------------------------------------- --}}

    <x-modal wire:model="openmodalVer" title="Información de la habitación" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        @if ($openmodalVer)

            <div class="flex md:grid-cols-2 gap-4">
                <div class="w-full bg-white dark:bg-gray-800 rounded-lg overflow-hidden flex flex-col md:flex-row">
                    <div class="relative w-full">

                        <div class="carousel-inner relative overflow-hidden w-full">
                            <section>
                                @if ($habitacion)
                                    {{--   @dd($habitacion) --}}
                                    @foreach ($habitacion?->galeria as $item)
                                        <img src="{{ asset('storage/' . $item->rutafoto) }}" alt="room-image">
                                    @endforeach
                                @endif
                            </section>
                        </div>
                    </div>
                </div>

                <!-- DATOS DEL INMUEBLE -->
                <div class="md:w-1/2 p-4">


                    <!-- Descripción -->
                    <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">
                        {{ $habitacion?->descripcion }}</h3>
                    <!-- Dirección -->
                    <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                        <img class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1" src="{{ asset('icons/item.svg') }}"
                            alt="item-bluely">
                        <span> <strong>Dirección: </strong> {{ $habitacion?->inmueble->direccion }}</span>
                    </p>

                    @foreach ($caracteristicas as $caracteriristica)
                        @foreach ($habitacion->caracteristicas as $item)
                            @if ($caracteriristica->id == $item->caracteristica_id)
                                <div class="flex items-center mb-2">
                                    <img class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1"
                                        src="{{ asset('icons/item.svg') }}" alt="item-bluely">
                                    <strong>{{ $caracteriristica->nombre }}: </strong>
                                    <span>{{ $item->descripcion }}</span>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                    <!-- Habitaciones -->

                    <!-- Precio -->
                    <div class="flex items-center mb-4">

                        <span class="text-2xl font-bold text-gray-800 dark:text-white">
                            <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                                ${{ $habitacion->precio }}
                            </p>
                        </span>
                    </div>


                    <br>
                    <div class="flex justify-start">

                        <x-button label="Cancelar" @click="$wire.cancel" />
                    </div>
                </div>

            </div>
        @endif

    </x-modal>


    <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" />
            <x-button label="Confirmar" class="btn-ghost bg-error" spinner @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>


    <style>
        section {
            display: flex;
            width: 100%;
            height: 100%;
        }

        section img {
            width: 0px;
            flex-grow: 1;
            object-fit: cover;
            opacity: .8;
            transition: .5s ease;
        }

        section img:hover {
            cursor: crosshair;
            width: 100%;
            opacity: 1;
            filter: contrast(120%);
        }

        .carousel {
            width: 100%;
        }

        .carousel-inner {
            height: 50vh;
        }
    </style>

</div>
                    </div>
                </div>

                <!-- DATOS DEL INMUEBLE -->
                <div class="md:w-1/2 p-4">


                    <!-- Descripción -->
                    <h3 class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">
                        {{ $habitacion?->descripcion }}</h3>
                    <!-- Dirección -->
                    <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                        <img class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1" src="{{ asset('icons/item.svg') }}"
                            alt="item-bluely">
                        <span> <strong>Dirección: </strong> {{ $habitacion?->inmueble->direccion }}</span>
                    </p>

                    @foreach ($caracteristicas as $caracteriristica)
                        @foreach ($habitacion->caracteristicas as $item)
                            @if ($caracteriristica->id == $item->caracteristica_id)
                                <div class="flex items-center mb-2">
                                    <img class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1"
                                        src="{{ asset('icons/item.svg') }}" alt="item-bluely">
                                    <strong>{{ $caracteriristica->nombre }}: </strong>
                                    <span>{{ $item->descripcion }}</span>
                                </div>
                            @endif
                        @endforeach
                    @endforeach
                    <!-- Habitaciones -->

                    <!-- Precio -->
                    <div class="flex items-center mb-4">

                        <span class="text-2xl font-bold text-gray-800 dark:text-white">
                            <p class="text-gray-600 dark:text-gray-300 mb-2 flex items-center">
                                ${{ $habitacion->precio }}
                            </p>
                        </span>
                    </div>


                    <br>
                    <div class="flex justify-start">

                        <x-button label="Cancelar" @click="$wire.cancel" />
                    </div>
                </div>

            </div>
        @endif

    </x-modal>


    <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" />
            <x-button label="Confirmar" class="btn-ghost bg-error" spinner @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>


    <style>
        section {
            display: flex;
            width: 100%;
            height: 100%;
        }

        section img {
            width: 0px;
            flex-grow: 1;
            object-fit: cover;
            opacity: .8;
            transition: .5s ease;
        }

        section img:hover {
            cursor: crosshair;
            width: 100%;
            opacity: 1;
            filter: contrast(120%);
        }

        .carousel {
            width: 100%;
        }

        .carousel-inner {
            height: 50vh;
        }
    </style>

</div>