<div>
    <!-- HEADER -->
    <x-header title="Respuesta a Solicitud de Permiso de uso de Suelo" separator progress-indicator>
    </x-header>
    <div>
        @if ($suelo)
            <x-accordion :openIndex="0">
                <x-accordion-item title="Documentos Cargados" :index="0">
                    <x-card shadow separator>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($suelo->documentosEntregados as $item)
                                <div>
                                    <x-button label="Ver archivo"
                                        @click="$wire.openmodalPreview('{{ $item['rutaDocumentoEntregado'] }}')" />
                                </div>
                            @endforeach
                        </div>
                    </x-card>
                </x-accordion-item>

                <x-accordion-item title="Establecimiento/Evento" :index="1">
                    <x-card shadow separator>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input inline label="Tipo Solicitud" value="{{ $suelo->tipoSolicitud }}"
                                :disabled="true" />
                            <x-input inline label="Establecimiento"
                                value="{{ $suelo->establecimientoEvento->razonSocial_Evento }}" :disabled="true" />
                            <x-input inline label="Tipo Identificación"
                                value="{{ $suelo->establecimientoEvento->tipoidentificacion->nombreTipoIdentificacion }}"
                                :disabled="true" />
                            <x-input inline label="Identificación Representante"
                                value="{{ $suelo->establecimientoEvento->identificacionRepresentante }}"
                                :disabled="true" />
                            <x-input inline label="Nombre Representante"
                                value="{{ $suelo->establecimientoEvento->nombreRepresentante }}" :disabled="true" />
                            <x-input inline label="Dirección"
                                value="{{ $suelo->establecimientoEvento->direccionEstablecimiento_Evento }}"
                                :disabled="true" />

                        </div>
                    </x-card>
                </x-accordion-item>

                <x-accordion-item title="Solicitante" :index="2">
                    <x-card shadow separator>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input inline label="Tipo Identificación"
                                value="{{ $suelo->solicitante->tipoidentificacion->nombreTipoIdentificacion }}"
                                :disabled="true" />
                            <x-input inline label="Identificación" value="{{ $suelo->solicitante->nroIdentificacion }}"
                                :disabled="true" />
                            <x-input inline label="Nombre" value="{{ $suelo->solicitante->nombreSolicitante }}"
                                :disabled="true" />
                            <x-input inline label="Dirección"
                                value="{{ $suelo->solicitante->ultimaDireccionSolicitante }}" :disabled="true" />
                        </div>
                    </x-card>
                </x-accordion-item>

                <x-accordion-item title="Predio" :index="3">
                    <x-card shadow separator>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input inline label="Ref. Larga" value="{{ $suelo->predio->ref_larga }}"
                                :disabled="true" />
                            <x-input inline label="Ref. Corta" value="{{ $suelo->predio->ref_corta }}"
                                :disabled="true" />
                            <x-input inline label="Matrícula" value="{{ $suelo->predio->matricula }}"
                                :disabled="true" />
                            <x-input inline label="Dirección" value="{{ $suelo->predio->direccion }}"
                                :disabled="true" />
                            <x-input inline label="Destino" value="{{ $suelo->predio->destino->nombreDestino }}"
                                :disabled="true" />
                        </div>
                    </x-card>
                </x-accordion-item>
            </x-accordion>
        @else
            <x-header subtitle="Solicitud de Permiso de uso de Suelo No Encontrada" separator progress-indicator>
            </x-header>
        @endif

        <x-form wire:submit="save">
            @if ($suelo)
                {{-- <x-form> --}}
                <input type="hidden" wire:model="form.suelo_id" value="{{ $suelo->id }}">

                <x-card title="Respuesta a Solicitud" shadow separator>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-input inline label="Nro. Consignación" wire:model="form.nroconsignacion" />
                        <x-checkbox label="¿Es un establecimiento?" wire:model.live="form.establecimientoSN" right />
                        <x-choices-offline label="Areas" wire:model.live="form.area_id" :options="$areas"
                            placeholder="Area ..." single searchable inline />
                        <x-choices-offline label="Actividad del POT" wire:model="form.actividadpot_id"
                            :options="$actividades" placeholder="Area ..." single searchable inline />
                    </div>
                    <div class="grid grid-cols-1gap-4 mb-4">
                        <x-choices-offline label="Cuadro de usos" wire:model="form.cuadrouso_id" :options="$cuadros"
                            placeholder="Area ..." single searchable inline />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-textarea inline label="Requerimientos" wire:model="form.requerimientos"
                            value="{{ $suelo->predio->ref_larga }}" />
                        <x-textarea inline label="Nota Adicional" wire:model="form.notaAdicional"
                            value="{{ $suelo->predio->ref_corta }}" />
                        {{-- <x-choices-offline label="Estado" wire:model.live="form.estado" :options="$estados"
                        placeholder="estado ..." single searchable inline /> --}}

                        {{-- <x-choices-offline label="Firma Secretario" wire:model="form.firmaSecretario" :options="$secres"
                        placeholder="Secretario ..." single searchable inline />
                    <x-choices-offline label="Firma Proyectó" wire:model="form.firmaElabora" :options="$proyec"
                        placeholder="Elabora ..." single searchable inline />
                    <x-choices-offline label="Firma Revisó" wire:model="form.firmaAprueba" :options="$aprobo"
                        placeholder="Aprueba ..." single searchable inline /> --}}
                    </div>
                </x-card>
            @endif
            <x-slot:actions>
                <x-button label="Cancelar" link="{{ route('suelos') }}" wire:loading.attr="disabled" />
                @if ($suelo)
                    @if ($this->puedeResponder($idsuelo))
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
        @if ($metadata)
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
        @endif

        <x-slot:actions>
            <x-button label="Cancel" @click="$wire.modalPreview = false" />
        </x-slot:actions>
    </x-modal>

</div>
