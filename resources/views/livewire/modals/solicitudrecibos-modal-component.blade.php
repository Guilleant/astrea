<div>
    <x-modal wire:model="openmodalcreate" title="Solicitudrecibos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Tiposolicitud" wire:model="form.tipoSolicitud" />
<x-input inline label="Solicitante_id" wire:model="form.solicitante_id" />
<x-input inline label="Telefononotificacion" wire:model="form.telefonoNotificacion" />
<x-input inline label="Correonotificacion" wire:model="form.correoNotificacion" />
<x-input inline label="Observaciones" wire:model="form.observaciones" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
