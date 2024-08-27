<div>
    <x-modal wire:model="openmodalcreate" title="Pautas" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">

                <div class="grid grid-col-1 justify-items-center">
                    <x-steps wire:model="step" class="w-full border my-5 p-5">
                        <x-step step="1" text="Datos Pauta">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-1">
                                <div class="col-span-3">
                                    <x-select inline label="Planes" :options="$plans" wire:model.live="form.plan_id" />
                                </div>
                                <div class="col-span-3">
                                    Información de plan
                                </div>


                                <x-input inline label="Dias" wire:model.live="dias" />
                                <x-datetime inline label="Fecha Inicio" wire:model.live="fechaInicio"
                                    icon="o-calendar" />
                                <x-datetime inline label="Fecha Fin" wire:model.live="fechaFin" icon="o-calendar" />
                            </div>
                        </x-step>
                        <x-step step="2" text="Habitaciones">
                            <x-header separator progress-indicator>
                                <x-slot:middle class="!justify-end">
                                    <div class="flex flex-col gap-4 sm:flex-row justify-end">
                                        <div>
                                            <x-input placeholder="Buscar..." wire:model.live.debounce="search" clearable
                                                icon="o-magnifying-glass" />
                                        </div>

                                        <div>
                                            <x-select label="" :options="$items"
                                                wire:model.live.debounce="numItems" />
                                        </div>

                                    </div>
                                </x-slot:middle>
                            </x-header>

                            <x-table :headers="$headers" :rows="$rows" wire:model="selected" selectable
                                @row-selection="console.log($event.detail)" />
                        </x-step>
                        <x-step step="3" text="Resumen" class="bg-orange-500/20">
                            Receive Product
                        </x-step>
                    </x-steps>

                    <div class="flex gap-1">
                        <x-button style="background-color: rgb(74 222 128);" icon="o-chevron-left" tooltip="Anterior"
                            @click="$wire.prev" wire:loading.attr="disabled" />
                        <x-button style="background-color: rgb(74 222 128);" icon="o-chevron-right" tooltip="Siguiente"
                            @click="$wire.next" wire:loading.attr="disabled" />
                    </div>
                </div>

                {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-1">
                    <div class="col-span-3">
                        <x-select inline label="Planes" :options="$plans" wire:model.live="form.plan_id" />
                    </div>
                    <div class="col-span-3">
                        Información de plan
                    </div>


                    <x-input inline label="Dias" wire:model.live="dias" />
                    <x-datetime inline label="Fecha Inicio" wire:model.live="fechaInicio" icon="o-calendar" />
                    <x-datetime inline label="Fecha Fin" wire:model.live="fechaFin" icon="o-calendar" />

                    <div class="col-span-3">
                        <x-header title="Habitaciones" separator progress-indicator>
                            <x-slot:middle class="!justify-end">
                                <div class="flex flex-col gap-4 sm:flex-row justify-end">
                                    <div>
                                        <x-input placeholder="Buscar..." wire:model.live.debounce="search" clearable
                                            icon="o-magnifying-glass" />
                                    </div>

                                    <div>
                                        <x-select label="" :options="$items"
                                            wire:model.live.debounce="numItems" />
                                    </div>

                                </div>
                            </x-slot:middle>
                        </x-header>
                    </div>

                    <div class="col-span-3">
                        <x-table :headers="$headers" :rows="$rows" wire:model="selected" selectable
                            @row-selection="console.log($event.detail)" />
                    </div>

                    <x-input inline label="Valorpagado" wire:model="valorPagado" />
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions> --}}
            </x-form>
        </div>
    </x-modal>
</div>
