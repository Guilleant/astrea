<div>
    <x-modal wire:model="openmodalcreate" title="Grupos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input label="Descripcion" wire:model="form.descripcion" />
                    <x-select label="Grupo_id" :options="$groups" wire:model.live.debounce="form.grupo_id" />
                    <x-input label="Nombre" wire:model="form.nombre" />
                    <x-select label="Tipo" :options="$tipos_grupo" wire:model.live.debounce="form.tipo" />
                </div>
                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
