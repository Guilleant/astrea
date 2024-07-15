<div>
    <x-modal wire:model="openmodalcreate" title="Valoracions" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Tipovaloracion_id" wire:model="form.tipovaloracion_id" />
                    <x-input inline label="Descripción" wire:model="form.descripcion" />
                    <x-input inline label="Valoracion" wire:model="form.valoracion" />
                    <x-input inline label="Habitacion_id" wire:model="form.habitacion_id" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
