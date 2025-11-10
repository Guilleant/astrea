<div>
    <!-- HEADER -->
    <x-header title="Usuarios" separator progress-indicator>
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
        {{-- <x-slot:actions>
            <x-button label="Filtrar" @click="$wire.drawer = true" responsive icon="o-funnel" />
        </x-slot:actions> --}}
    </x-header>

    <!-- TABLE  -->
    <x-card>
        <x-button label="Nuevo" icon="o-document-plus" class="btn-primary" @click="$wire.openModalCreate()"
            wire:loading.attr="disabled" />

        <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>
            @scope('actions', $item)
                <div class="flex justify-items-end">
                    <x-button icon="o-pencil-square" @click="$wire.openModalCreate({{ $item['id'] }})"
                        class="btn-ghost btn-sm text-green-500" tooltip="Editar" wire:loading.attr="disabled" />

                    <x-button icon="o-square-3-stack-3d" @click="$wire.userRoles({{ $item['id'] }})"
                        class="btn-ghost btn-sm text-blue-500" tooltip="Roles" wire:loading.attr="disabled" />

                    <x-button icon="o-users" @click="$wire.userData({{ $item['id'] }}, '{{ $item->space }}')"
                        class="btn-ghost btn-sm text-blue-500"
                        tooltip="{{ $item->space === 'Interno' ? 'Datos Agente' : 'Datos Usuario' }}"
                        wire:loading.attr="disabled" />

                    @if ($item->agente)
                        <x-button icon="o-minus-circle" @click="$wire.delete({{ $item->agente->id }}, 1)"
                            class="btn-ghost btn-sm text-red-500" tooltip="Eliminar Agente" wire:loading.attr="disabled"
                            wire:loading.attr="disabled" />
                    @endif

                    @if ($item->userEmpresa->first())
                        <x-button icon="o-minus-small" @click="$wire.delete({{ $item->userEmpresa->first()->id }}, 2)"
                            class="btn-ghost btn-sm text-red-500" tooltip="Eliminar Usuario Empresa"
                            wire:loading.attr="disabled" wire:loading.attr="disabled" />
                    @endif

                    <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }}, 0)"
                        class="btn-ghost btn-sm text-red-500" tooltip="Eliminar" wire:loading.attr="disabled"
                        wire:loading.attr="disabled" />
                </div>
            @endscope

            @scope('cell_agente', $item)
                @if ($item->agente)
                    <x-badge :value="'Agente'" class="badge-primary" />
                @endif
            @endscope
        </x-table>
    </x-card>

    <!-- FILTER DRAWER -->
    {{-- <x-drawer wire:model="drawer" title="Filtros" right separator with-close-button class="lg:w-1/3">
        <x-input placeholder="Buscar..." wire:model.live.debounce="search" icon="o-magnifying-glass"
            @keydown.enter="$wire.drawer = false" />

        <x-slot:actions>
            <x-button label="Reiniciar" icon="o-x-mark" wire:click="clear" wire:loading.attr="disabled" />
            <x-button label="Hecho" icon="o-check" class="btn-primary" @click="$wire.drawer = false" />
        </x-slot:actions>
    </x-drawer> --}}

    <x-modal wire:model="openmodaldelete"
        title="¿Desea Eliminar {{ $tipoDelete == 0 ? '' : ($tipoDelete == 1 ? 'Agente' : 'Usuario de empresa') }}?"
        class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" wire:loading.attr="disabled" />
            <x-button label="Confirmar" class="btn-ghost bg-error" wire:loading.attr="disabled"
                @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>

    @livewire('modals.users-modal-component', ['openmodalcreate' => $openmodalcreate, 'idEdit' => $idEdit], key($idmodalcreate))
    @livewire('modals.userroles-modal-component', ['openmodaluserroles' => $openmodaluserroles, 'idEdit' => $idEdit], key($idmodaluserroles))
    @livewire('modals.userdata-modal-component', ['openmodaluserdata' => $openmodaluserdata, 'idEdit' => $idEdit, 'tipoData' => $tipoData], key($idmodaluserdata))

</div>
