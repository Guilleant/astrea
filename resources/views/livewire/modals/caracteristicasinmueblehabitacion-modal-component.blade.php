<div>
    <x-modal wire:model="openmodalcaracteristica" title="Caracteristicas de habitaciones"
        personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-4 gap-1">
                    <x-header title="Características asignadas" class="col-span-3" size="txt-sm"
                        style="margin-bottom: 0% !important;" separator />
                    <div class="flex justify-center">
                        <x-header title="Acciones" size="txt-sm" style="margin-bottom: 0% !important;" separator />
                    </div>
                </div>
                <div class="grid
                            grid-cols-4 gap-1">
                    @foreach ($form->tienecaracteristicas as $item)
                        <input type="text" readonly
                            value="{{ $item['caracteristica']['nombre'] . '/' . $item['descripcion'] }}"
                            class="col-span-3 block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <div class="flex justify-center">
                            <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                                class="btn-ghost btn-sm text-red-500" tooltip="Eliminar" wire:loading.attr="disabled" />
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-4 gap-1 mt-4">
                    <x-header title="Caracteristicas para asignar" class="col-span-2" size="txt-sm"
                        style="margin-bottom: 0% !important;" separator />
                    <x-header title="Descripción" size="txt-sm" style="margin-bottom: 0% !important;" separator />
                    <div class="flex justify-center">
                        <x-header title="Acciones" size="txt-sm" style="margin-bottom: 0% !important;" separator />
                    </div>
                    @foreach ($notiene as $item)
                        <input type="text" readonly value="{{ $item->nombre . '/' . $item->descripcion }}"
                            tooltip="Nombre de la característica"
                            class="col-span-2 block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <input type="text" wire:model="form.descripcions.{{ $item->id }}"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <div class="flex justify-center">
                            <x-button icon="o-squares-plus" @click="$wire.add({{ $item['id'] }})"
                                class="btn-ghost btn-sm text-green-500" tooltip="Agregar"
                                wire:loading.attr="disabled" />
                        </div>
                    @endforeach
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>

    <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" wire:loading.attr="disabled" />
            <x-button label="Confirmar" class="btn-ghost bg-error" wire:loading.attr="disabled"
                @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>
</div>
