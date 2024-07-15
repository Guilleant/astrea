<div>
    <x-modal wire:model="openmodalcreate" title="Propietarioarrendatarios" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Tipoidentificacion_id" wire:model="form.tipoidentificacion_id" />
                    <x-input inline label="Nroidentificacion" wire:model="form.nroidentificacion" />
                    <x-input inline label="Razonsocial" wire:model="form.razonsocial" />
                    <x-input inline label="Direccion" wire:model="form.direccion" />
                    <x-input inline label="Telefono" wire:model="form.telefono" />
                    <x-input inline label="Email" wire:model="form.email" />
                    <x-input inline label="Grupo_id" wire:model="form.grupo_id" />
                    <x-input inline label="User_id" wire:model="form.user_id" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
