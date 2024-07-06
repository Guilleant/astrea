<div>
    <x-modal wire:model="openmodalcreate" title="Propietarioarrendatarios" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input label="Tipoidentificacion_id" wire:model="form.tipoidentificacion_id" />
                    <x-input label="Nroidentificacion" wire:model="form.nroidentificacion" />
                    <x-input label="Razonsocial" wire:model="form.razonsocial" />
                    <x-input label="Direccion" wire:model="form.direccion" />
                    <x-input label="Telefono" wire:model="form.telefono" />
                    <x-input label="Email" wire:model="form.email" />
                    <x-input label="Grupo_id" wire:model="form.grupo_id" />
                    <x-input label="User_id" wire:model="form.user_id" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" spinner="save, cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save, cancel" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
