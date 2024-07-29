<div>
    <x-modal wire:model="openmodalcreate" title="Propietarioarrendatarios" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- <x-input inline label="Tipoidentificacion_id" wire:model="form.tipoidentificacion_id" /> --}}
                    <x-select inline label="Tipo de identificacion" wire:model.live.debounce="form.tipoidentificacion_id"
                        :options="$tipoIdentificacions" />
                    <x-input inline label="Numero de identificacion" wire:model="form.nroidentificacion" />
                    <x-input inline label="Razon social" wire:model="form.razonsocial" />
                    <x-input inline label="Direccion" wire:model="form.direccion" />
                    <x-input inline label="Telefono" wire:model="form.telefono" />
                    <x-input inline label="Correo" wire:model="form.email" />
                    {{-- <x-input inline label="Grupo_id" wire:model="form.grupo_id" /> --}}
                    <x-select inline label="Tipo" wire:model.live.debounce="form.tipo" :options="$types" />
                    <x-select inline label="Grupo de usuario" wire:model.live.debounce="form.grupo_id"
                        :options="$groups" />
                    {{-- <x-input inline label="User_id" wire:model="form.user_id" /> --}}
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
