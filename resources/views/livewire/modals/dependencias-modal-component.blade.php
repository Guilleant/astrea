@push('miscss')
    <link rel="stylesheet" href="{{ asset('css/choicesoffline.css') }}">
@endpush

<div>
    <x-modal wire:model="openmodalcreate" title="Dependencias" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-choices-offline label="Entidad" wire:model="form.entidad_id" :options="$entidades"
                        placeholder="entidad ..." single searchable inline />
                    <x-choices-offline label="Cuenta de Usuario de Dependencia" wire:model="form.user_id"
                        :options="$users" placeholder="Dependencia ..." single searchable inline />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
