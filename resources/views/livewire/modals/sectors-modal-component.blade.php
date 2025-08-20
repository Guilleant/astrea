<div>
    <x-modal wire:model="openmodalcreate" title="Sector" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-input inline label="Nombresector" wire:model="form.nombreSector" />
                    <x-textarea inline label="Descripcionsector" wire:model="form.descripcionSector" />
                    <x-textarea inline label="Subsector" wire:model="form.subSector" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Db_dia" wire:model="form.db_dia" />
                    <x-input inline label="Db_noche" wire:model="form.db_noche" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
