<div>
    <!-- HEADER -->
    <x-header title="Procesos" separator progress-indicator>
    </x-header>

    <!-- TABLE  -->
    <x-card>
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 lg:grid-cols-6 gap-4">

                    <div class="col-span-1 lg:col-span-2">
                        {{-- @if (!$form->file) --}}
                        <!-- Dropzone -->
                        <div class="flex items-center justify-center w-full">
                            <!-- Contenedor del dropzone y la barra de carga -->
                            <div class="w-full h-64">
                                <!-- Dropzone: solo visible cuando no hay archivo cargado y no está en proceso de carga -->
                                <label for="dropzone-file{{ $idFileInput }}"
                                    class="flex flex-col items-center justify-center w-full h-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600"
                                    wire:loading.attr="disabled" wire:target="form.file">
                                    <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span
                                            class="font-semibold">Haz clic para subir</span> o arrastra
                                        y
                                        suelta</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Cualquier tipo
                                        de
                                        archivo
                                        permitido</p>

                                    <input id="dropzone-file{{ $idFileInput }}" type="file" class="hidden"
                                        wire:model="newFile" multiple />
                                </label>
                            </div>
                        </div>
                        {{-- @endif --}}
                    </div>

                    <div class="col-span-1 lg:col-span-4">
                        <!-- Vista previa del archivo cargado o su nombre -->
                        @if ($form->file)
                            <div class="flex overflow-x-auto gap-4 p-2 border rounded-md max-h-60">
                                <div class="flex gap-4">
                                    @php
                                        $item = $form->file;
                                    @endphp
                                    @foreach ($form->file as $key => $item)
                                        <!-- Contenedor de cada evidencia -->
                                        <div class="flex-shrink-0 w-40">
                                            @if (strpos($item->getMimeType(), 'image') !== false)
                                                <!-- Imagen -->
                                                <img src="{{ $item->temporaryUrl() }}" alt="Document"
                                                    class="w-full h-40 object-cover rounded shadow cursor-pointer"
                                                    onclick="window.open('{{ $item->temporaryUrl() }}', '_blank')" />
                                            @else
                                                <!-- Documento no visualizable (icono) -->
                                                <div class="w-full h-40 flex items-center justify-center bg-gray-200 rounded shadow cursor-pointer"
                                                    onclick="window.open('{{ $item->getClientOriginalName() }}', '_blank')">
                                                    <span class="text-gray-600 text-2xl">
                                                        📄
                                                    </span>
                                                </div>
                                            @endif

                                            <div class="flex flex-col items-center mt-2">
                                                <x-button icon="o-trash" @click="$wire.removeFile({{ $key }})"
                                                    class="btn-ghost btn-sm text-red-500"
                                                    tooltip="Eliminar {{ $item->getClientOriginalName() }}"
                                                    wire:loading.attr="disabled" />
                                                <span class="block w-full text-xs text-gray-700 truncate mt-1"
                                                    title="{{ $item->getClientOriginalName() }}">
                                                    {{ $item->getClientOriginalName() }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-choices-offline label="Dependencias" wire:model.live="form.dependencia_id" :options="$dependencias"
                            single searchable />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-datetime label="Fecha Proceso" wire:model="form.fechaproceso" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Numero Proceso" wire:model="form.numeroproceso" />
                    </div>

                    <div class="col-span-1 lg:col-span-4">
                        <x-input label="Link del proceso" wire:model="form.link" />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Días Respuesta" wire:model="form.diasrespuesta" />
                    </div>

                    <div class="col-span-1 lg:col-span-3">
                        <x-choices-offline label="Clase de Proceso" wire:model="form.clase_id" :options="$clases" single
                            searchable />
                    </div>
                    <div class="col-span-1 lg:col-span-3">
                        <x-choices-offline label="Despacho" wire:model="form.despacho_id" :options="$despachos" single
                            searchable />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-choices-offline label="Abogado" wire:model="form.abogado_id" :options="$abogados" single
                            searchable />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Numero Identificación" wire:model.blur="form.numeroidentificacion" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-choices-offline label="Tipo de documento" wire:model="form.tipodocumento_id"
                            :options="$tipos" placeholder="Tipo de documento ..." single searchable />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Nombre Demandante" wire:model="form.nombre" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Teléfono Demandante" wire:model="form.telefono" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Correo demandante" wire:model="form.email" />
                    </div>

                    <div class="col-span-1  lg:col-span-4">
                        <x-textarea label="Concepto" wire:model="form.concepto" />
                    </div>

                    {{-- <div class="col-span-1">
                        <x-input label="Estado_id" wire:model="form.estado_id" />
                    </div> --}}

                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Monto" wire:model="form.monto" />
                    </div>
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" link="{{ route('procesos') }}" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-card>
</div>

@push('miscss')
    <link rel="stylesheet" href="{{ asset('css/choicesoffline.css') }}">
@endpush
