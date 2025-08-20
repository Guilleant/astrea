<div>
    <x-modal wire:model="openmodalcreate" title="Tipo de solicitud" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-input inline label="Nombretiposolicitud" wire:model="form.nombreTipoSolicitud" />
                    <x-textarea inline label="Descripciontiposolicitud" wire:model="form.descripcionTipoSolicitud" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
