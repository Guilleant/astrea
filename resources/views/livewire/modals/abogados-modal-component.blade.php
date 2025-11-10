<div>
    <x-modal wire:model="openmodalcreate" title="Abogados" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-choices-offline label="Dependencia" wire:model="form.dependencia_id" :options="$dependencias"
                        placeholder="Dependencia ..." single searchable inline />
                    <x-choices-offline label="Cuenta de Usuario Abogado" wire:model="form.user_id" :options="$users"
                        placeholder="Cuenta de usuario para abogado ..." single searchable inline />
                    <x-choices-offline label="Tipo de documento" wire:model="form.tipodocumento_id" :options="$tipos"
                        placeholder="Tipo de valor ..." single searchable inline />
                    <x-input inline label="Numeroidentificacion" wire:model="form.numeroidentificacion" />
                    <x-input inline label="Telefono" wire:model="form.telefono" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
