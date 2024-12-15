<div>
    <x-modal wire:model="openmodalcreate" title="Escalamientos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- <x-input inline label="Ticket_id" wire:model="form.ticket_id" /> --}}
                    <x-choices-offline label="Ticket id" wire:model="form.categoria_id" :options="$dataesticketid"
                        placeholder="Buscar Ticket..." single searchable />
                    {{-- <x-input inline label="Agente_anterior_id" wire:model="form.agente_anterior_id" /> --}}
                    <x-choices-offline label="Agente anterior id" wire:model="form.categoria_id" :options="$dataesagentesan"
                        placeholder="Buscar Agente anterior..." single searchable />
                    {{-- <x-input inline label="Agente_actual_id" wire:model="form.agente_actual_id" /> --}}
                    <x-choices-offline label="Agente actual id" wire:model="form.categoria_id" :options="$dataesagentesac"
                        placeholder="Buscar Agente actual..." single searchable />
                    <x-input inline label="Motivoescalamiento" wire:model="form.motivoescalamiento" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
