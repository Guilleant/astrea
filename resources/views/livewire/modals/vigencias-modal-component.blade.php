<div>
    <x-modal wire:model="openmodalcreate" title="Vigencias" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 Pgap-4">
                    <x-input inline label="Nombre" wire:model="form.nombre" />
                    @php
                        $config1 = [
                            'altInput' => true,
                            'altFormat' => 'd/F/Y',
                            'dateFormat' => 'Y-m-d',
                            'locale' => 'co',
                        ];
                    @endphp
                    <x-datepicker label="Fecha Inicial" wire:model="form.fechaInicial" icon="o-calendar"
                        :config="$config1" />
                    <x-datepicker label="Fecha Final" wire:model="form.fechaFinal" icon="o-calendar"
                        :config="$config1" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
