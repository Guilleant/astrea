<div>
    <x-modal wire:model="openmodalcreate" title="UserEmpresas" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1  gap-4">
                    {{-- <x-input inline label="Empresa_id" wire:model="form.empresa_id" /> --}}
                    <x-choices-offline label="Empresa" wire:model="form.empresa_id" :options="$datanombreempresas"
                        placeholder="Buscar empresa..." single searchable />
                    <x-choices-offline label="Usuario" wire:model="form.user_id" :options="$datausuario"
                        placeholder="Buscar usuario..." single searchable />
                    <x-input inline label="Telefono" wire:model="form.telefono" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
