<div>
    <x-modal wire:model="openmodalcreate" title="Tickets" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 gap-4">
                    <x-input inline label="Consecutivo" wire:model="form.consecutivo" />
                    
                    <x-input inline label="Descripcion" wire:model="form.descripcion" />

                    <x-select 
                    label="Estado" 
                    icon="o-user" 
                    :options="[
                    ['id' => 'seleccione_un_estado', 'name' => 'Seleccione un estado'],
                    ['id' => 'abierto', 'name' => 'Abierto'],
                    ['id' => 'cerrado', 'name' => 'Cerrado'],
                    ['id' => 'cancelado', 'name' => 'Cancelado'],
                    ]" 
                    wire:model="form.estado" />

                    <x-datetime label="Date + Time" wire:model="form.fechaCierre" icon="o-calendar" type="datetime-local" />

                    <x-choices-offline label="User_Empresa" wire:model="form.user_empresa_id" :options="$data" placeholder="Buscar User Empresa ..."
                        single searchable inline/>

                    <x-choices-offline label="Categoria" wire:model="form.categoria_id" :options="$datacategoriaid" placeholder="Buscar Categoria ..."
                        single searchable inline/>

                    <x-choices-offline label="Agente" wire:model="form.agente_id" :options="$dataagenteid" placeholder="Buscar Categoria ..."
                        single searchable inline/>
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
