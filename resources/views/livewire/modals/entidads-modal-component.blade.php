<div>
    <x-modal wire:model="openmodalcreate" title="Entidad" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-input inline label="Nit" wire:model="form.nit" />
                    <x-input inline label="Nombre" wire:model="form.nombre" />
                    <x-input inline label="Direccion" wire:model="form.direccion" />
                    <x-input inline label="Telefono" wire:model="form.telefono" />
                    <x-input inline label="Email" wire:model="form.email" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
