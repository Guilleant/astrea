<div>
    <x-modal wire:model="openmodalcreate" title="Respuestasolicituds" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Suelo_id" wire:model="form.suelo_id" />
                    <x-input inline label="Establecimientosn" wire:model="form.establecimientoSN" />
                    <x-input inline label="Area_id" wire:model="form.area_id" />
                    <x-input inline label="Actividadpot_id" wire:model="form.actividadpot_id" />
                    <x-input inline label="Cuadrouso_id" wire:model="form.cuadrouso_id" />
                    <x-input inline label="Requerimientos" wire:model="form.requerimientos" />
                    <x-input inline label="Notaadicional" wire:model="form.notaAdicional" />
                    <x-input inline label="Firmasecretario" wire:model="form.firmaSecretario" />
                    <x-input inline label="Firmaelabora" wire:model="form.firmaElabora" />
                    <x-input inline label="Firmaaprueba" wire:model="form.firmaAprueba" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
