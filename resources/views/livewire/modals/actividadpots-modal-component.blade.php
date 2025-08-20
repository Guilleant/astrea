<div>
    <x-modal wire:model="openmodalcreate" title="Actividades POT" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Articulo" wire:model="form.articulo" />
                    <x-input inline label="Titulo del Articulo" wire:model="form.tituloArticulo" />
                    <x-input inline label="Nro. Norma" wire:model="form.nroNorma" />
                    <x-input inline label="Titulo de la Norma" wire:model="form.tituloNorma" />
                </div>
                <div class="grid grid-cols-1 gap-4">
                    <x-textarea inline label="Descripción de la Norma" wire:model="form.descripcionNorma" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
