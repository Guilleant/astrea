<div>
    <x-modal wire:model="openmodalcreate"
        title="Redireccionar Proceso {{ $proceso?->numeroproceso . ' - ' . $proceso?->dependencia?->user->name }}"
        personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-choices-offline label="Dependencias" wire:model="form.dependencia_id" :options="$dependencias" single
                        searchable />
                    <x-textarea inline label="Observación" wire:model="form.observacion" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>

                <x-errors title="¡Algo falta!" description="Por favor, revisar." icon="o-face-frown" />
            </x-form>
        </div>
    </x-modal>
</div>
