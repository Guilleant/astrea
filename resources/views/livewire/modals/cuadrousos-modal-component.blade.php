<div>
    <x-modal wire:model="openmodalcreate" title="Cuadro de usos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <x-choices-offline label="Vigencia" wire:model="form.vigencia_id" :options="$vigencias"
                        placeholder="Vigencia ..." single searchable inline />
                    <x-choices-offline label="Ficha" wire:model="form.ficha_id" :options="$fichas"
                        placeholder="Ficha ..." single searchable inline />
                    <x-choices-offline label="Tratamiento" wire:model="form.tratamiento_id" :options="$tratamientos"
                        placeholder="Tratamiento ..." single searchable inline />
                    <x-choices-offline label="Area" wire:model="form.area_id" :options="$areas" placeholder="Area ..."
                        single searchable inline />
                </div>
                <div class="grid grid-cols-1 gap-2">
                    <x-textarea inline label="Permitidos" wire:model="form.permitidos" />
                    <x-textarea inline label="Condicionados" wire:model="form.condicionados" />
                    <x-textarea inline label="Altoimpacto" wire:model="form.altoImpacto" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
