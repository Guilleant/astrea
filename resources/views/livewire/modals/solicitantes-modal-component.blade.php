<div>
    <x-modal wire:model="openmodalcreate" title="Solicitantes" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-choices-offline label="Tipo Identificación" wire:model="form.tipoidentificacion_id"
                        :options="$tiposidentificacion" placeholder="Tipo Identificación ..." single searchable inline />
                    <x-input inline label="Nroidentificacion" wire:model="form.nroIdentificacion" />
                    <x-input inline label="Nombresolicitante" wire:model="form.nombreSolicitante" />
                    <x-input inline label="Ultimadireccionsolicitante" wire:model="form.ultimaDireccionSolicitante" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
