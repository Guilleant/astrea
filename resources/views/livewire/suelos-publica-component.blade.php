<div>
    <div class="flex justify-center items-start min-h-screen bg-base-200 px-4 mt-24">
        <div class="w-full max-w-4xl flex flex-col gap-6">
            <div class="w-full mt-4">
                <x-form wire:submit="save">
                    <x-card title="Solicitud de Certificado de uso de suelos"
                        subtitle="Documentos requeridos: {{ $textoDocumentos }}" shadow separator>
                        <div class="w-full" style="min-height: 500px; @media (max-width: 767px) { min-height: 1500px; }">
                            <x-steps wire:model="step" class="border-y border-base-content/10 my-5 py-5">
                                <x-step step="1" text="Cargue documentación">
                                    <div class="grid grid-cols-1 gap-4">
                                        {{-- @if (!$form->file) --}}
                                        <!-- Dropzone -->
                                        <div class="flex items-center justify-center w-full">
                                            <!-- Contenedor del dropzone y la barra de carga -->
                                            <div class="w-full h-64">
                                                <!-- Dropzone: solo visible cuando no hay archivo cargado y no está en proceso de carga -->
                                                <label for="dropzone-file{{ $idFileInput }}"
                                                    class="flex flex-col items-center justify-center w-full h-full border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600"
                                                    wire:loading.attr="disabled" wire:target="form.file">
                                                    <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400"
                                                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                        fill="none" viewBox="0 0 20 16">
                                                        <path stroke="currentColor" stroke-linecap="round"
                                                            stroke-linejoin="round" stroke-width="2"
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

                                                    <input id="dropzone-file{{ $idFileInput }}" type="file"
                                                        class="hidden" wire:model="newFile" multiple />
                                                </label>
                                            </div>
                                        </div>
                                        {{-- @endif --}}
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
                                                                <x-button icon="o-trash"
                                                                    @click="$wire.removeFile({{ $key }})"
                                                                    class="btn-ghost btn-sm text-red-500"
                                                                    tooltip="Eliminar {{ $item->getClientOriginalName() }}"
                                                                    wire:loading.attr="disabled" />
                                                                <span
                                                                    class="block w-full text-xs text-gray-700 truncate mt-1"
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
                                </x-step>
                                <x-step step="2" text="Establecimiento">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end mb-4">
                                        <x-choices-offline label="Tipo Certificado" wire:model="form.tipoSolicitud"
                                            :options="$tipos" placeholder="Tipo de certificado uso de suelo ..." single
                                            searchable inline />

                                        <div class="flex w-full">
                                            <div class="flex-1">
                                                <x-choices-offline label="Establecimiento"
                                                    wire:model.live="form.establecimientoEvento_id" :options="$establecimientos"
                                                    placeholder="Establecimiento ..." single searchable inline />
                                            </div>
                                            <div class="ml-2 flex items-end">
                                                @if (!$form->establecimientoEvento_id)
                                                    <x-button title="Nuevo Establecimiento" icon="o-document-plus"
                                                        class="btn-primary" @click="$wire.openModalCreateEst()"
                                                        wire:loading.attr="disabled" />
                                                @endif
                                            </div>
                                        </div>

                                        <x-input inline label="Razón Social/Evento" wire:model="form.razonSocial_Evento"
                                            :disabled="$form->establecimientoEvento_id ? true : false" />
                                        <x-choices-offline label="Tipo Identificación"
                                            wire:model="form.tipoidentificacion_id" :options="$tiposidentificacion"
                                            placeholder="Tipo Identificación ..." single searchable inline
                                            :disabled="$form->establecimientoEvento_id ? true : false" />
                                        <x-input inline label="Nro. Identificación"
                                            wire:model="form.identificacionRepresentante" :disabled="$form->establecimientoEvento_id ? true : false" />
                                        <x-input inline label="Nombre Representante"
                                            wire:model="form.nombreRepresentante" :disabled="$form->establecimientoEvento_id ? true : false" />
                                    </div>
                                    <div class="grid grid-cols-1 gap-4">
                                        <x-input inline label="Dirección"
                                            wire:model="form.direccionEstablecimiento_Evento" :disabled="$form->establecimientoEvento_id ? true : false" />
                                    </div>
                                </x-step>
                                <x-step step="3" text="Solicitante">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end mb-4">
                                        <input type="hidden" wire:model="form.solicitante_id" />
                                        <x-input inline label="Nro. Identificación"
                                            wire:model.blur="form.nroIdentificacion" />
                                        <x-choices-offline label="Tipo Identificación"
                                            wire:model="form.tipoidentificacion_id2" :options="$tiposidentificacion"
                                            placeholder="Tipo Identificación ..." single searchable inline />
                                    </div>
                                    <div class="grid grid-cols-1 gap-4">
                                        <x-input inline label="Nombre Solicitante"
                                            wire:model.live="form.nombreSolicitante" />
                                        <x-input inline label="Ultima dirección"
                                            wire:model.live="form.ultimaDireccionSolicitante" />
                                    </div>
                                </x-step>
                                <x-step step="4" text="Predio/Notificación">
                                    <div class="grid grid-cols-1 gap-4 items-end mb-4">
                                        <x-input inline label="Referencia Catastral/Matricula/Dirección"
                                            wire:model="form.referenciaCatastral" {{-- wire:focus="recargaReferenciaCatastral"  --}}
                                            wire:blur="actualizarPredio" />
                                        <x-choices-offline label="Predio" wire:model="form.predio_id"
                                            :options="$predios" placeholder="Tipo de certificado uso de suelo ..." single
                                            searchable inline />
                                    </div>
                                    <div
                                        class="grid
                                    grid-cols-1 md:grid-cols-2 gap-4 items-end">
                                        <x-input inline label="Telefononotificacion"
                                            wire:model="form.telefonoNotificacion" />
                                        <x-input inline label="Correonotificacion"
                                            wire:model="form.correoNotificacion" />
                                        <x-textarea inline label="Objetivo" wire:model="form.objetivo" />
                                        <x-textarea inline label="Pretenciones" wire:model="form.pretenciones" />
                                    </div>
                                </x-step>
                            </x-steps>
                        </div>
                        <x-slot:actions>
                            <div class="flex justify-between items-center w-full mt-8">
                                <div class="flex gap-2">
                                    <x-button wire:click="prev" icon="o-backward" title="Previo" />
                                    @foreach ($steps as $paso)
                                        @if ($step != $paso)
                                            <x-button wire:click="setStep({{ $paso }})" circle
                                                :class="$step == $paso ? 'btn-primary' : 'btn-ghost'" title="{{ $paso }}"
                                                label="{{ $paso }}" />
                                        @else
                                            <x-button circle class="btn-primary" title="{{ $paso }}"
                                                label="{{ $paso }}" />
                                        @endif
                                    @endforeach
                                    <x-button wire:click="next" icon="o-forward" title="Siguiente" />
                                </div>
                                <div class="flex gap-2">
                                    @if ($step == 4)
                                        <x-button label="Cancelar" @click="$wire.cancel"
                                            wire:loading.attr="disabled" />
                                        <x-button label="Guardar" class="btn-primary" type="submit"
                                            wire:loading.attr="disabled" />
                                    @endif
                                </div>
                            </div>
                        </x-slot:actions>
                    </x-card>
                    <x-errors title="¡Algo falta!" description="Por favor, revisar." icon="o-face-frown" />
                </x-form>

            </div>
        </div>
    </div>

    @livewire('modals.establecimientoeventos-modal-component', ['openmodalcreate' => $openmodalcreate, 'idEdit' => $idEdit], key($idmodalcreate))
</div>
