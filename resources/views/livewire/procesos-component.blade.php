<div>
    <!-- HEADER -->
    <x-header title="Procesos" separator progress-indicator>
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
        <x-button label="Nuevo" icon="o-document-plus" class="btn-primary" link="{{ route('procesosc') }}"
            wire:loading.attr="disabled" />

        <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>
            @scope('actions', $item)
                <div class="flex justify-items-end">
                    <x-button icon="o-pencil-square" @click="$wire.openModalCreate({{ $item['id'] }})"
                        class="btn-ghost btn-sm text-green-500" tooltip="Editar" wire:loading.attr="disabled" />

                    <x-button icon="o-arrows-right-left" @click="$wire.openModalRedirection({{ $item['id'] }})"
                        class="btn-ghost btn-sm text-green-500" tooltip="Redireccionar" wire:loading.attr="disabled" />

                    <x-button icon="o-arrow-path" @click="$wire.openModalEstadoProceso({{ $item['id'] }})"
                        class="btn-ghost btn-sm text-green-500" tooltip="Actualizar estado" wire:loading.attr="disabled" />

                    <x-button icon="o-list-bullet" @click="$wire.verTrazabilidad({{ $item['id'] }})"
                        class="btn-ghost btn-sm text-purple-500" tooltip="Ver Trazabilidad" wire:loading.attr="disabled" />

                    <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                        class="btn-ghost btn-sm text-red-500" tooltip="Eliminar" wire:loading.attr="disabled" />
                </div>
            @endscope

            @scope('cell_estado.nombre', $item)
                <x-badge value="{{ $item->estado->nombre }}"
                    style="background-color: rgb(255 165 0 / var(--tw-bg-opacity, 1)); height:75%" />
            @endscope

            @scope('cell_link', $item)
                @if ($item->link)
                    <x-button link="{{ $item->link }}" external icon="o-link" tooltip="{{ $item->link }}" />
                @endif
            @endscope
        </x-table>
    </x-card>

    <!-- FILTER DRAWER -->
    <x-drawer wire:model="drawer" title="Filtros" right separator with-close-button class="lg:w-1/3">
        <x-input placeholder="Buscar..." wire:model.live.debounce="search" icon="o-magnifying-glass"
            @keydown.enter="$wire.drawer = false" />

        <x-slot:actions>
            <x-button label="Reiniciar" icon="o-x-mark" wire:click="clear" spinner />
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

    @livewire('modals.procesos-modal-component', ['openmodalcreate' => $openmodalcreate, 'idEdit' => $idEdit], key($idmodalcreate))
    @livewire('modals.redireccions-modal-component', ['openmodalcreate' => $openmodalredireccion, 'idEdit' => $idEdit], key($idmodalredireccion))
    @livewire('modals.estadoprocesos-modal-component', ['openmodalcreate' => $openmodalestadoproceso, 'idEdit' => $idEdit], key($idmodalestadoproceso))
    @livewire('modals.trazabilidads-view-modal-component', ['openmodalvertrazabilidad' => $openmodalvertrazabilidad, 'idEdit' => $idEdit], key($idmodalvertrazabilidad))
</div>
