<div>
    <x-modal wire:model="openmodalcreate" title="CategoriaAgentes" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    {{-- <x-input inline label="Categoria_id" wire:model="form.categoria_id" /> --}}
                    <x-choices-offline label="Categoria" wire:model="form.categoria_id" :options="$datacategoriaid"
                        placeholder="Buscar categoria..." single searchable />
                    {{-- <x-input inline label="Agente_id" wire:model="form.agente_id" /> --}}
                    <x-choices-offline label="Agente" wire:model="form.agente_id" :options="$dataagenteid"
                        placeholder="Buscar Agente..." single searchable />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
