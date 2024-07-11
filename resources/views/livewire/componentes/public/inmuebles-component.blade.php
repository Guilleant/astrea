<div class="w-full">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- HEADER -->
    <x-header title="Inmuebles" separator progress-indicator>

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
            <x-button label="Nuevo" icon="o-document-plus" class="btn-primary" @click="$wire.openModalCreate()"
                spinner="openModalCreate()" />

            <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>
                @scope('cell_estado', $inmueble)
                    @php

                        $style = 'color: #fff;';
                        switch ($inmueble->estado) {
                            case 'Disponible':
                                $style = 'background-color: #10B981; color: #fff;';
                                break;
                            case 'No disponible':
                                $style = 'background-color: #EF4444; color: #fff;';
                                break;
                            case 'En revisión':
                                $style = 'background-color: #F59E0B; color: #fff;';
                                break;
                            default:
                                $style = 'background-color: #6B7280; color: #fff;';
                                break;
                        }
                    @endphp
                    <x-badge :value="$inmueble->estado" style="{{ $style }}" />
                @endscope
                @scope('actions', $item)
                    <div class="flex justify-items-end">
                        <x-button icon="o-eye" @click="$wire.openModalVer({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-blue-500" />
                        <x-button icon="o-pencil-square" @click="$wire.edit({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-green-500" />
                        {{-- <x-button icon="o-document-minus" @click="window.location.href='{{ route('pdf', $item['id']) }}'"
                            class="btn-ghost btn-sm text-blue-800" /> 
                        <x-button icon="o-squares-plus" @click="$wire.openModalAddHabitacion({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-blue-800" />--}}

                        <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-red-500" />
                    </div>
                @endscope
            </x-table>
        </x-card>

    </div>


    <x-modal wire:model="openmodalVer" title="Información del inmueble" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">

        <div class="flex md:grid-cols-2 gap-4">
            <div
                class="w-full bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden flex flex-col md:flex-row">
                <div class="relative w-full">
                  
                    <div class="carousel-inner relative overflow-hidden w-full">
                        <section>
                           
                            @if ($inmueble?->galeria)
<<<<<<< HEAD
                          {{--  @dd($inmueble?->galeria) --}}
                            <img src="{{ asset('storage/'. substr($inmueble?->galeria[0]['rutafoto'],7)) }}" alt="Stored Image" class="w-full">
=======

                            <img src="{{ asset('storage/'. $inmueble?->galeria[0]['rutafoto']) }}" alt="Stored Image" class="w-full">
>>>>>>> 559f2cae945fc5b15fd5803ec73e6b4cbad950cb
                               
                            @endif
                        </section>
                    </div>

                    @switch($inmueble?->estado)
                        @case('Disponible')
                            <div class="absolute top-2 left-2 bg-green-500 text-white px-2 py-1 rounded-full">
                                {{ $inmueble->estado }}
                            </div>
                        @break

                        @case('No disponible')
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded-full">
                                {{ $inmueble->estado }}
                            </div>
                        @break

                        @case('En revisión')
                            <div class="absolute top-2 left-2 bg-yellow-500 text-white px-2 py-1 rounded-full">
                                {{ $inmueble->estado }}
                            </div>
                        @break

                        @default
                    @endswitch

                </div>
            </div>
            
            <!-- DATOS DEL INMUEBLE -->
            <div class="md:w-1/2 p-4">
              
                @foreach ($caracteristicas as $item)
                    {{ $item }}
                @endforeach
                <!-- Descripción -->
                <h3 class="text-2xl font-semibold mb-6">
                    {{ $inmueble?->descripcion }}</h3>
                <!-- Dirección -->
                <p class="text-xlmb-2 flex items-center">
                    <i class="fas fa-map-pin mr-2"></i>
                    {{ $inmueble?->direccion }}
                </p>
                <!-- Habitaciones -->
                <div class="flex items-center mb-2">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="text-gray-600 dark:text-gray-300">3 habitaciones</span>
                </div>
                <!-- Baños -->
                <div class="flex items-center mb-2">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 mr-1"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span class="text-gray-600 dark:text-gray-300">2 Baños</span>
                </div>
              
                <!-- Precio -->
               {{--  <div class="flex items-center ">

                    <span class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">
                        <p class="text-gray-600 dark:text-gray-300 flex items-center">
                            Precio: {{ $inmueble?->canon }}
                        </p>
                    </span>
                   
                </div>
                <!-- Administración -->
                <div class="flex items-center mb-2">

                    <span class="text-xl font-semibold mb-2 text-gray-800 dark:text-white">
                        <p class="text-gray-600 dark:text-gray-300 flex items-center">
                            Administración: {{ $inmueble?->administracion }}
                        </p>
                    </span>
                </div>
 --}}

                <br>
                <div class="flex justify-start">
                  {{--   <x-button @click="$wire.edit({{ $idEdit }})" label="Editar"
                        class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded text-green-500"
                        style="color: aliceblue;" /> --}}
                    <x-button label="Cancelar" @click="$wire.cancel" />
                </div>
            </div>

        </div>


    </x-modal>


    <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" />
            <x-button label="Confirmar" class="btn-ghost bg-error" spinner @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>

    @livewire('modals.inmuebles-modal-component', ['openmodalcreate' => $openmodalcreate, 'idEdit' => $idEdit, 'personalWidth' => $personalWidth], key($idmodalcreate))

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

        .carousel-item {
            transition: opacity 0.7s ease-in-out;
        }

        .carousel-open:checked+.carousel-item {
            opacity: 1;
        }

        .control {
            top: 50%;
            transform: translateY(-50%);
        }

        .custom-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .custom-grid img {
            height: 150px;
            width: 250px;
        }
    </style>

</div>


