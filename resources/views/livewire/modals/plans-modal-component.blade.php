<div>
    <x-modal wire:model="openmodalcreate" title="Plans" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-1">
                    <div class="col-span-2">
                        <x-input label="Nombre" wire:model="form.nombre" />
                    </div>
                    <div class="col-span-2">
                        <x-textarea label="Descripción" wire:model="form.descripcion" placeholder="" hint=""
                            rows="2" inline />
                    </div>
                    <x-input label="Valor Quincenal" wire:model="form.valor15dias" />
                    <x-input label="Valor Mensual" wire:model="form.valormes" />
                    <x-input label="Habitaciones mínimas" wire:model="form.minhabitaciones" />
                    <x-input label="Habitaciones máximas" wire:model="form.maxhabitaciones" />
                    <x-select label="¿Se puede retomar?" icon="o-user" :options="$retomaropciones"
                        wire:model.live="form.retomar" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" spinner="save, cancel" />
                    <x-button label="Guardar" class="btn-primary" type="submit" spinner="save, cancel" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
