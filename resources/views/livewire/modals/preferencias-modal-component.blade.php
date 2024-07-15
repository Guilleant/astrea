<div>
    <x-modal wire:model="openmodalcreate" title="Preferencias" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md: grid-cols-2 gap-4">
                    <x-input inline label="Nombre de la preferencia" wire:model="form.nombre" />
                    <x-textarea label="Descripción" wire:model="form.descripcion" placeholder="" hint=""
                        rows="4" />
                </div>
                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
