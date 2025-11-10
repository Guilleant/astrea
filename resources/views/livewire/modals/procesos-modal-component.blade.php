@push('miscss')
    <link rel="stylesheet" href="{{ asset('css/choicesoffline.css') }}">
@endpush

<div>
    <x-modal wire:model="openmodalcreate" title="Procesos" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 lg:grid-cols-6 gap-4">

                    <div class="col-span-1 lg:col-span-2">
                        <x-choices-offline label="Dependencias" wire:model.live="form.dependencia_id" :options="$dependencias"
                            single searchable />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-datetime label="Fecha Proceso" wire:model="form.fechaproceso" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Numero Proceso" wire:model="form.numeroproceso" />
                    </div>

                    <div class="col-span-1 lg:col-span-4">
                        <x-input label="Link del proceso" wire:model="form.link" />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Días Respuesta" wire:model="form.diasrespuesta" />
                    </div>

                    <div class="col-span-1 lg:col-span-3">
                        <x-choices-offline label="Clase de Proceso" wire:model="form.clase_id" :options="$clases" single
                            searchable />
                    </div>
                    <div class="col-span-1 lg:col-span-3">
                        <x-choices-offline label="Despacho" wire:model="form.despacho_id" :options="$despachos" single
                            searchable />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-choices-offline label="Abogado" wire:model="form.abogado_id" :options="$abogados" single
                            searchable />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Numero Identificación" wire:model.blur="form.numeroidentificacion" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-choices-offline label="Tipo de documento" wire:model="form.tipodocumento_id"
                            :options="$tipos" placeholder="Tipo de documento ..." single searchable />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Nombre Demandante" wire:model="form.nombre" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Teléfono Demandante" wire:model="form.telefono" />
                    </div>
                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Correo demandante" wire:model="form.email" />
                    </div>

                    <div class="col-span-1  lg:col-span-2">
                        <x-textarea label="Concepto" wire:model="form.concepto" />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-choices-offline label="Estado del proceso" wire:model="form.estado_id" :options="$estados"
                            placeholder="Estado del proceso ..." single searchable disabled />
                    </div>

                    <div class="col-span-1 lg:col-span-2">
                        <x-input label="Monto" wire:model="form.monto" />
                    </div>
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
