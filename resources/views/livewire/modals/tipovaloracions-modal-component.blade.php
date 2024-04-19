<div>
    <x-modal wire:model="openmodalcreate" title="TipoValoracions" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div grid grid-cols-1 md: grid-cols-2>
                    <x-input label="Nombre" wire:model="form.nombre" />
                    <x-input label="Descripcion" wire:model="form.descripcion" />
                </div>
                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
