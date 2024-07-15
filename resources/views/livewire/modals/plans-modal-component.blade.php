<div>
    <x-modal wire:model="openmodalcreate" title="Plans" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-1">
                    <div class="col-span-2">
                        <x-input inline label="Nombre" wire:model="form.nombre" />
                    </div>
                    <div class="col-span-2">
                        <x-textarea label="Descripción" wire:model="form.descripcion" placeholder="" hint=""
                            rows="2" inline />
                    </div>
                    <x-input inline label="Valor Quincenal" wire:model="form.valor15dias" />
                    <x-input inline label="Valor Mensual" wire:model="form.valormes" />
                    <x-input inline label="Habitaciones mínimas" wire:model="form.minhabitaciones" />
                    <x-input inline label="Habitaciones máximas" wire:model="form.maxhabitaciones" />
                    <x-select inline label="¿Se puede retomar?" icon="o-user" :options="$retomaropciones"
                        wire:model.live="form.retomar" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
