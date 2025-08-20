<div>
    <x-modal wire:model="openmodalcreate" title="Establecimiento/evento" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-input inline label="Razón Social/Evento" wire:model="form.razonSocial_Evento" />
                    <x-choices-offline label="Tipo Identificación" wire:model="form.tipoidentificacion_id"
                        :options="$tiposidentificacion" placeholder="Tipo Identificación ..." single searchable inline />
                    <x-input inline label="Nro. Identificación" wire:model="form.identificacionRepresentante" />
                    <x-input inline label="Nombre Representante" wire:model="form.nombreRepresentante" />
                    <x-input inline label="Dirección" wire:model="form.direccionEstablecimiento_Evento" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
