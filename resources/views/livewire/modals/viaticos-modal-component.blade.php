<div>
    <x-modal wire:model="openmodalcreate" title="Viaticos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- <x-input inline label="Ticket_id" wire:model="form.ticket_id" /> --}}
                    <x-choices-offline label="Ticket id" wire:model="form.categoria_id" :options="$datavitcketsid"
                        placeholder="Buscar Ticket..." single searchable />
                    {{-- <x-input inline label="Agente_id" wire:model="form.agente_id" /> --}}
                    <x-choices-offline label="Agente id" wire:model="form.categoria_id" :options="$dataviagentesid"
                        placeholder="Buscar Agente..." single searchable />
                    <x-input inline label="Descripcion" wire:model="form.descripcion" />
                    <x-input inline label="Monto" wire:model="form.monto" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
