<div>
    <x-modal wire:model="openmodalcreatesuelo" title="Suelos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <x-steps wire:model="step" class="border-y border-base-content/10 my-5 py-5">
                    <x-step step="2" text="Cargue documentación">
                    </x-step>
                    <x-step step="2" text="Establecimiento">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end mb-4">
                            <x-choices-offline label="Tipo Certificado" wire:model="form.tipoSolicitud"
                                :options="$tipos" placeholder="Tipo de certificado uso de suelo ..." single searchable
                                inline />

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

                            {{-- Se captura el establecimiento o evento que solicita el certificado de uso de suelo. --}}
                            <x-input inline label="Razón Social/Evento" wire:model="form.razonSocial_Evento"
                                :disabled="$form->establecimientoEvento_id ? true : false" />
                            <x-choices-offline label="Tipo Identificación" wire:model="form.tipoidentificacion_id"
                                :options="$tiposidentificacion" placeholder="Tipo Identificación ..." single searchable inline
                                :disabled="$form->establecimientoEvento_id ? true : false" />
                            <x-input inline label="Nro. Identificación" wire:model="form.identificacionRepresentante"
                                :disabled="$form->establecimientoEvento_id ? true : false" />
                            <x-input inline label="Nombre Representante" wire:model="form.nombreRepresentante"
                                :disabled="$form->establecimientoEvento_id ? true : false" />
                        </div>
                        <div class="grid grid-cols-1 gap-4">
                            <x-input inline label="Dirección" wire:model="form.direccionEstablecimiento_Evento"
                                :disabled="$form->establecimientoEvento_id ? true : false" />

                        </div>

                    </x-step>
                    <x-step step="3" text="Solicitante">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end mb-4">
                            <input type= "hidden" wire:model="form.solicitante_id" />
                            <x-input inline label="Nro. Identificación" wire:model.blur="form.nroIdentificacion" />
                            <x-choices-offline label="Tipo Identificación" wire:model="form.tipoidentificacion_id2"
                                :options="$tiposidentificacion" placeholder="Tipo Identificación ..." single searchable inline />

                        </div>
                        <div class="grid grid-cols-1 gap-4">
                            <x-input inline label="Nombre Solicitante" wire:model.live="form.nombreSolicitante" />
                            <x-input inline label="Ultima dirección"
                                wire:model.live="form.ultimaDireccionSolicitante" />
                        </div>
                    </x-step>

                    <x-step step="4" text="Predio/Notificación">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                            <x-input inline label="Predio_id" wire:model="form.predio_id" />
                            <x-input inline label="Telefononotificacion" wire:model="form.telefonoNotificacion" />
                            <x-input inline label="Correonotificacion" wire:model="form.correoNotificacion" />
                            <x-textarea inline label="Objetivo" wire:model="form.objetivo" />
                            <x-textarea inline label="Pretenciones" wire:model="form.pretenciones" />
                        </div>


                    </x-step>
                </x-steps>
                <x-slot:actions>
                    <div class="flex justify-between items-center w-full">
                        <div class="flex gap-2">
                            <x-button wire:click="prev" icon="o-backward" title="Previo" />
                            <x-button wire:click="next" icon="o-forward" title="Siguiente" />
                        </div>
                        <div class="flex gap-2">
                            @if ($step == 4)
                                <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                                <x-button label="Guardar" class="btn-primary" type="submit"
                                    wire:loading.attr="disabled" />
                            @endif
                        </div>
                    </div>
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>

    @livewire('modals.establecimientoeventos-modal-component', ['openmodalcreate' => $openmodalcreate, 'idEdit' => $idEdit], key($idmodalcreate))
</div>
