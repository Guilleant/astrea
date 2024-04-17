<div>
    <x-modal wire:model="openmodalcreate" title="Caracteristicas" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <x-input label="Nombre de la característica" wire:model="form.nombre" />
                <x-textarea label="Descripción" wire:model="form.descripcion" placeholder="" hint="" rows="4"/>
                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
