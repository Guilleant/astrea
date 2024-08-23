<div>
    <x-modal wire:model="openmodalcreate" title="Cuenta" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                @if ($editing && auth()->user()->roles[0]->name == 'Administrador')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <x-select placeholder="Selecciona un propietario" wire:model="form.propietarioarrendatario_id"
                                label="Propietario" :options="$propietarioArrendatariosOptions" disabled />
                        </div>
                        <div class="col-span-2">
                            <x-input type="text" wire:model="form.numerocuentabancaria" label="Número de cuenta"
                                disabled />
                        </div>
                        <div class="col-span-1">
                            <x-select placeholder="Selecciona una opción" wire:model="form.activa"
                                label="¿Cuenta activa?" :options="$activaOptions" />
                        </div>
                        <div class="col-span-1">
                            <x-select placeholder="Selecciona un banco" wire:model="form.banco_id" label="Banco"
                                :options="$bancosOptions" disabled />
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="col-span-2">
                            @hasrole('Administrador')
                                <x-select placeholder="Selecciona un propietario"
                                    wire:model="form.propietarioarrendatario_id" label="Propietario" :options="$propietarioArrendatariosOptions" />
                            @endhasrole
                            @hasrole('Pautar')
                                <x-select wire:model="form.propietarioarrendatario_id" label="Propietario" :options="[
                                    [
                                        'id' => auth()->user()->propietarioarrendatario->id,
                                        'name' => auth()->user()->propietarioarrendatario->razonsocial,
                                    ],
                                ]"
                                    disabled />
                            @endhasrole
                        </div>
                        <div class="col-span-2">
                            <x-input type="text" wire:model="form.numerocuentabancaria" label="Número de cuenta" />
                        </div>
                        <div class="col-span-1">
                            <x-select placeholder="Selecciona una opción" wire:model="form.activa"
                                label="¿Cuenta activa?" :options="$activaOptions" />
                        </div>
                        <div class="col-span-1">
                            <x-select placeholder="Selecciona un banco" wire:model="form.banco_id" label="Banco"
                                :options="$bancosOptions" />
                        </div>
                    </div>
                @endif

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
