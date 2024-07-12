<div>
    <!-- HEADER -->
    <x-header title="Pautas" separator progress-indicator>
    </x-header>

    <!-- TABLE  -->
    <x-card>

    </x-card>

    <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" />
            <x-button label="Confirmar" class="btn-ghost bg-error" spinner @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>
</div>
