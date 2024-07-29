<div>
    @hasrole('Administrador')
        <!-- HEADER -->
        <x-header title="Manejar cuentas" separator progress-indicator>
            <x-slot:middle class="!justify-end">
                <div class="flex flex-col gap-4 sm:flex-row justify-end">
                    <div>
                        <x-input placeholder="Buscar..." wire:model.live.debounce="search" clearable
                            icon="o-magnifying-glass" />
                    </div>

                    <div>
                        <x-select label="" :options="$items" wire:model.live.debounce="numItems" />
                    </div>

                </div>
            </x-slot:middle>
            <x-slot:actions>
                <x-button label="Filtrar" @click="$wire.drawer = true" responsive icon="o-funnel" />
            </x-slot:actions>
        </x-header>

        <!-- TABLE  -->
        <x-card>
            <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>
                @scope('actions', $item)
                    <div class="flex justify-items-end">
                        <x-button icon="o-pencil-square" @click="$wire.openModalCreate({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-green-500" tooltip="Editar" wire:loading.attr="disabled" />

                        <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-red-500" tooltip="Eliminar" wire:loading.attr="disabled" />
                    </div>
                @endscope
            </x-table>
        </x-card>

        <!-- FILTER DRAWER -->
        <x-drawer wire:model="drawer" title="Filtros" right separator with-close-button class="lg:w-1/3">
            <x-input placeholder="Buscar..." wire:model.live.debounce="search" icon="o-magnifying-glass"
                @keydown.enter="$wire.drawer = false" />

            <x-slot:actions>
                <x-button label="Reiniciar" icon="o-x-mark" wire:click="clear" wire:loading.attr="disabled" />
                <x-button label="Hecho" icon="o-check" class="btn-primary" @click="$wire.drawer = false" />
            </x-slot:actions>
        </x-drawer>

        <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
            <div>Click "Cancelar" or presione ESC para salir.
            </div>

            <x-slot:actions>
                <x-button label="Cancelar" @click="$wire.cancelDelete()" wire:loading.attr="disabled" />
                <x-button label="Confirmar" class="btn-ghost bg-error" wire:loading.attr="disabled"
                    @click="$wire.confirmDelete()" />
            </x-slot:actions>
        </x-modal>
    @endhasrole

    @hasanyrole('Pautar|Arrendatario')
        <x-header title="Mi cuenta" separator progress-indicator />
        <x-form wire:submit="editPropietarioarrendatario()">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-select inline label="Tipo de identificacion" wire:model="editForm.tipoidentificacion_id"
                    :options="$tipoIdentificacions" />
                <x-input inline label="Nroidentificacion" wire:model="editForm.nroidentificacion" />
                <x-input inline label="Razonsocial" wire:model="editForm.razonsocial" />
                <x-input inline label="Direccion" wire:model="editForm.direccion" />
                <x-input inline label="Telefono" wire:model="editForm.telefono" />
                <x-input inline label="Email" wire:model="editForm.email" />
                <x-select inline label="Grupo" wire:model="editForm.grupo_id" :options="$groups" />
            </div>

            <x-slot:actions>
                <x-button label="Editar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
            </x-slot:actions>
        </x-form>
    @endhasanyrole

    @livewire('modals.propietarioarrendatarios-modal-component', ['openmodalcreate' => $openmodalcreate, 'idEdit' => $idEdit], key($idmodalcreate))
</div>
