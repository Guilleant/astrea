<div>
    <x-modal wire:model="openmodalcreate" title="Contratos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">

        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input label="nombredocumento" wire:model="form.nombredocumento" />
                    <x-input label="descripcion" wire:model="form.descripcion" />                    
                </div>
                <x-markdown wire:model="cuerpocontrato" label="Blog post" />

            </x-form>
        </div>
        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancel" />
            <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
        </x-slot:actions>
    </x-modal>



</div>
