<div>
    <x-modal wire:model="openmodalcreate" title="Predios" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Ref_larga" wire:model="form.ref_larga" />
                    <x-input inline label="Ref_corta" wire:model="form.ref_corta" />
                    <x-input inline label="Matricula" wire:model="form.matricula" />
                    <x-input inline label="Direccion" wire:model="form.direccion" />
                </div>
                <div class="grid grid-cols-1 gap-4">
                    <x-choices-offline label="Destino" wire:model="form.destino_id" :options="$destinos"
                        placeholder="Destino ..." single searchable inline />
                    <x-choices-offline label="Estrato" wire:model="form.estrato" :options="$estratos"
                        placeholder="Estrato ..." single searchable inline />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
