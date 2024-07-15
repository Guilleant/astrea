<div>
    <x-modal wire:model="openmodalcreate" title="Categorías" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md: grid-cols-2 gap-2">
                    <div class="col-span-2">
                        <x-input inline label="Nombre" wire:model="form.nombre" />
                    </div>
                    <div class="col-span-2">
                        <x-textarea label="Descripción" wire:model="form.descripcion" placeholder="" hint=""
                            rows="4" inline />
                    </div>
                    <div class="col-span-2">
                        <x-select inline label="Categoria padre" :options="$categorias"
                            wire:model.live="form.categoria_id" />
                    </div>
                </div>
                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
