<div>
    <x-modal wire:model="openmodalcreate" title="Categorias" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div grid grid-cols-1 md: grid-cols-2>
                    <x-input label="Nombre" wire:model="form.nombre" />
                    <x-input label="Descripcion" wire:model="form.descripcion" />
                    {{-- <x-choices label="Categoria" wire:model.live.debounce="form.categoria_id" :options="$categorias" single /> --}}
                    <x-select label="Categoria_id" :options="$categorias" wire:model.live.debounnce="form.categoria_id" />
                </div>
                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
