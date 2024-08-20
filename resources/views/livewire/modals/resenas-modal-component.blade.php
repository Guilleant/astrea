<div>
    <x-modal wire:model="openmodalcreate" title="Resenas" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <x-select label="Habitacion" :options="$selectOptionsHabitacion" wire:model="form.habitacion_id" disabled />
                    </div>
                    <div class="col-span-2">
                        <x-textarea label="Descripción" wire:model="form.descripcion" rows="3" inline />
                    </div>
                    <div class="col-span-1">
                        <x-input inline label="Estrellas" wire:model="form.estrellas" />
                    </div>
                    <div class="col-span-1">
                        <x-select inline label="Autor de reseña" :options="$propietarioarrendatarioOptions"
                            wire:model="form.propietarioarrendatario_id" disabled />
                    </div>
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <button wire:loading.attr="disabled" type="submit"
                        class="px-4 py-2 bg-[#1ec1b1] text-white rounded-md transition-all hover:brightness-90">
                        Guardar
                    </button>
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
