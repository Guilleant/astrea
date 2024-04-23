<div>
    <x-modal wire:model="openmodalcreate" title="Categorías" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <x-input label="Nombre" wire:model="form.nombre" />
                <x-textarea label="Descripción" wire:model="form.descripcion" placeholder="" hint="" rows="4"
                    inline />
                <x-select label="Subcategoría de" :options="$categorias" wire:model.live.debounnce="form.categoria_id" />

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
