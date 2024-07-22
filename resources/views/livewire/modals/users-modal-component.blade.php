<div>
    <x-modal wire:model="openmodalcreate" title="Users" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-input inline label="Name" wire:model="form.name" />
                    <x-input inline label="Email" wire:model="form.email" />
                    <x-input inline label="Password" wire:model="form.password" type="password" />
                    <x-input inline label="Confirmar Password" wire:model="form.password_confirmation"
                        type="password" />
                    <x-select inline label="Entorno" icon="o-user" :options="$entornos" wire:model.live="form.space" />
                    @if ($form->space === 'Externo')
                        <x-select inline label="Tipo" icon="o-user" :options="$tipos" wire:model="form.type" />
                    @endif
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
