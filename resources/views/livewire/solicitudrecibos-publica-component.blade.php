<div>
    <div class="flex justify-center items-start min-h-screen bg-base-200 px-4 mt-24">
        <div class="w-full max-w-4xl flex flex-col gap-6">
            <div class="w-full mt-4">
                <x-form wire:submit="save">
                    <x-card title="Solicitud de Recibos" shadow separator>
                        <div class="w-full" style="min-height: 500px; @media (max-width: 767px) { min-height: 1500px; }">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end mb-4">
                                <input type="hidden" wire:model="form.solicitante_id" />
                                <x-input inline label="Nro. Identificación" wire:model.blur="form.nroIdentificacion" />
                                <x-choices-offline label="Tipo Identificación" wire:model="form.tipoidentificacion_id2"
                                    :options="$tiposidentificacion" placeholder="Tipo Identificación ..." single searchable inline />
                            </div>
                            <div class="grid grid-cols-1 gap-4">
                                <x-input inline label="Nombre Solicitante" wire:model.live="form.nombreSolicitante" />
                                <x-input inline label="Ultima dirección"
                                    wire:model.live="form.ultimaDireccionSolicitante" />
                                <x-input inline label="Telefononotificacion" wire:model="form.telefonoNotificacion" />
                                <x-input inline label="Correonotificacion" wire:model="form.correoNotificacion" />
                                <x-textarea inline label="Observaciones" wire:model="form.observaciones" />
                            </div>
                        </div>
                        <x-slot:actions>
                            <div class="flex justify-end gap-2 w-full mt-8">
                                <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                                <x-button label="Guardar" class="btn-primary" type="submit"
                                    wire:loading.attr="disabled" />
                            </div>
                        </x-slot:actions>
                    </x-card>
                    <x-errors title="¡Algo falta!" description="Por favor, revisar." icon="o-face-frown" />
                </x-form>
            </div>
        </div>
    </div>
</div>
