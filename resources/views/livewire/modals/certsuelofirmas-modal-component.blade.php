<div>
    <x-modal wire:model="openmodalcreate" title="Firmas para los certificados" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-choices-offline label="Tipo de solicitud" wire:model="form.tipoSolicitud_id" :options="$tipoSolicitudes"
                        placeholder="Tipo de Solicitud ..." single searchable inline />
                    <x-choices-offline label="Firma autorizada" wire:model="form.firmaAutorizada_id" :options="$firmasAutorizadas"
                        placeholder="Firma autorizasa ..." single searchable inline />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
