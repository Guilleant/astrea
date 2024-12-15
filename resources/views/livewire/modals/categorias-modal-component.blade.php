<div>
    <x-modal wire:model="openmodalcreate" title="Categorias" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Nombre" wire:model="form.nombre" />
                    <x-input inline label="Descripcion" wire:model="form.descripcion" />
                    <x-input inline label="Tiempo" wire:model="form.tiempo" />
                    <x-input inline label="Unidad" wire:model="form.unidad" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
