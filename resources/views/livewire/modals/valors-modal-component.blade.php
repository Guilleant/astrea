<div>
    <x-modal wire:model="openmodalcreate" title="Valors" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-choices-offline label="Tipo de Valor" wire:model="form.tipovalor_id" :options="$tipos"
                        placeholder="Tipo de valor ..." single searchable inline />
                    <x-input inline label="Valor" wire:model="form.valor" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
