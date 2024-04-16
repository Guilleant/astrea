<div>
    <x-modal wire:model="openmodalcreate" title="Preferencias" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <x-input label="Nombre Documento" wire:model="form.nombredocumento" />
                <x-textarea label="Descripción" wire:model="form.descripcion" />

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
