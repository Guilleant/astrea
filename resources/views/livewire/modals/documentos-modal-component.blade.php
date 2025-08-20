<div>
    <x-modal wire:model="openmodalcreate" title="Documentos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Nombre" wire:model="form.nombreDocumento" />
                    <x-input inline label="Abreviatura" wire:model="form.abreviaturaDocumento" />
                </div>
                <div class="grid grid-cols-1 gap-4">
                    <x-textarea inline label="Descripción" wire:model="form.descripcionDocumento" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
