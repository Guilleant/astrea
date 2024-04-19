<div>
    <x-modal wire:model="openmodalcreate" title="Grupos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <x-input label="Nombre" wire:model="form.nombre" />
                <x-input label="Descripcion" wire:model="form.descripcion" />
                {{-- <pre class="max-w-screen-sm">{{ $groups }}</pre> --}}
                <x-select label="Grupo id" :options="$groups" wire:model.live.debounce="form.grupo_id" />
                <x-select label="Tipo" :options="$tipos_grupo" wire:model.live.debounce="form.tipo"/>
                
                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
