<div>
    <!-- HEADER -->
    <x-header title="Respuesta a Solicitud de Recibo" separator progress-indicator>
    </x-header>
    <div>
        @if ($recibo)
            <x-accordion :openIndex="0">
                <x-accordion-item title="Solicitante" :index="2">
                    <x-card shadow separator>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input inline label="Tipo Identificación"
                                value="{{ $recibo->solicitante->tipoidentificacion->nombreTipoIdentificacion }}"
                                :disabled="true" />
                            <x-input inline label="Identificación" value="{{ $recibo->solicitante->nroIdentificacion }}"
                                :disabled="true" />
                            <x-input inline label="Nombre" value="{{ $recibo->solicitante->nombreSolicitante }}"
                                :disabled="true" />
                            <x-input inline label="Dirección"
                                value="{{ $recibo->solicitante->ultimaDireccionSolicitante }}" :disabled="true" />
                            <x-input inline label="Teléfono Notificación" value="{{ $recibo->telefonoNotificacion }}"
                                :disabled="true" />
                            <x-input inline label="Correo Notificación" value="{{ $recibo->correoNotificacion }}"
                                :disabled="true" />
                        </div>
                    </x-card>
                </x-accordion-item>
            </x-accordion>
        @else
            <x-header subtitle="Solicitud de Recibo No Encontrado" separator progress-indicator>
            </x-header>
        @endif

        <x-form wire:submit="save">
            @if ($recibo)
                <input type="hidden" wire:model="form.solicitudrecibo_id" value="{{ $recibo->id }}">
                <x-card title="Respuesta a Solicitud" shadow separator>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="grid grid-cols-1 gap-4">
                            @if (!$form->file)
                                <!-- Dropzone -->
                                <div class="flex items-center justify-center w-full">
                                    <!-- Contenedor del dropzone y la barra de carga -->
                                    <div class="w-full h-64">
                                        <!-- Dropzone: solo visible cuando no hay archivo cargado y no está en proceso de carga -->
                                        <label for="dropzone-file{{ $idFileInput }}"
                                            class="flex flex-col items-center justify-center w-full h-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600"
                                            wire:loading.attr="disabled" wire:target="form.file">
                                            <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400"
                                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 20 16">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                            </svg>
                                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span
                                                    class="font-semibold">Haz clic para subir</span> o arrastra y suelta
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Se admite solo pdf.</p>

                                            <input id="dropzone-file{{ $idFileInput }}" type="file" class="hidden"
                                                wire:model="form.file" accept="application/pdf" />
                                        </label>
                                    </div>
                                </div>
                            @endif
                            <!-- Vista previa del archivo cargado o su nombre -->
                            @if ($form->file)
                                <div class="flex overflow-x-auto gap-4 p-2 border rounded-md max-h-60">
                                    <div class="flex gap-4">
                                        @php
                                            $item = $form->file;
                                        @endphp
                                        {{-- @foreach ($form->file as $key => $item) --}}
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

                                            <x-button icon="o-trash" @click="$wire.removeFile()"
                                                class="btn-ghost btn-sm text-red-500" tooltip="Eliminar"
                                                wire:loading.attr="disabled" />
                                        </div>
                                        {{-- @endforeach --}}
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div>
                            <x-textarea inline label="Observaciones" wire:model="form.observaciones" />
                        </div>
                    </div>
                </x-card>
            @endif
            <x-slot:actions>
                <x-button label="Cancelar" link="{{ route('suelos') }}" wire:loading.attr="disabled" />
                @if ($recibo)
                    @if ($this->puedeResponder($idrecibo))
                        @if ($guardarz)
                            <x-button label="Pasar {{ $guardarz }}"
                                @click="$wire.form.estado='{{ $guardarz }}'" class="btn-warning" type="submit"
                                wire:loading.attr="disabled" />
                        @endif
                        @if ($guardar)
                            <x-button label="Guardar {{ $guardar }}"
                                @click="$wire.form.estado='{{ $guardar }}'" class="btn-primary" type="submit"
                                wire:loading.attr="disabled" />
                        @endif
                        @if ($guardary)
                            <x-button label="Guardar cómo {{ $guardary }} "
                                @click="$wire.form.estado='{{ $guardary }}'" style="background-color: #04AA6D;"
                                type="submit" wire:loading.attr="disabled" />
                        @endif
                    @endif
                @endif
            </x-slot:actions>

            <x-errors title="Oops!" description="Please, fix them." icon="o-face-frown" />
        </x-form>
    </div>

    <x-modal wire:model="modalPreview" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        {{-- @if ($metadata)
            @if ($metadata['mime'] === 'application/pdf')
                <embed id="visorPDF" src="{{ $rutadoc }}" frameborder="0" width="100%" height="400px">
            @elseif (str_contains($metadata['mime'], 'image/'))
                <img src="{{ $rutadoc }}" alt="Document"
                    class="w-full h-full object-cover rounded shadow cursor-pointer"
                    onclick="window.open('{{ $rutadoc }}', '_blank')" />
            @else
                <!-- Documento no visualizable (icono) -->
                <div class="w-full h-full flex items-center justify-center bg-gray-200 rounded shadow cursor-pointer"
                    onclick="window.open('{{ $rutadoc }}', '_blank')">
                    <span class="text-gray-600 text-2xl">
                        📄
                    </span>
                </div>
            @endif
        @else
            <x-header subtitle="Documento No Encontrado" separator progress-indicator>
            </x-header>
        @endif --}}

        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.modalPreview = false" />
        </x-slot:actions>
    </x-modal>

</div>
