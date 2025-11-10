<div>
    <x-modal wire:model="openmodaluserdata" title="Datos de Usuario {{ $user ? $user->name : '' }}"
        personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-choices-offline wire:model="form.empresa_id" :options="$empresas" placeholder="Buscar ..." single
                        searchable />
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
