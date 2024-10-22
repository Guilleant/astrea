<div>
    <x-modal wire:model="openmodalserviciosplan"
        title="Servicios de Planes ({{ $form->plan ? $form->plan->nombre : '' }})" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid
                            grid-cols-7 xs:grid-cols-3 gap-1 mb-2">
                    <div class="col-span-3">
                        <label for="nombre">Servicio</label>
                        <input type="text" tooltip="Nombre del servicios" wire:model="form.nombre" id="nombre"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('form.nombre')
                            <p style="margin-top: 0.5rem; font-size: 0.75rem; line-height: 1rem; color: rgb(220 38 38);">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label for="dias">Dias</label>
                        <input type="number" tooltip="Cobertura" wire:model="form.dias" id="dias"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('form.dias')
                            <p style="margin-top: 0.5rem; font-size: 0.75rem; line-height: 1rem; color: rgb(220 38 38);">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label for="valor">Valor</label>
                        <input type="number" tooltip="Valor del servicio" wire:model="form.valor" id="valor"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        @error('form.valor')
                            <p style="margin-top: 0.5rem; font-size: 0.75rem; line-height: 1rem; color: rgb(220 38 38);">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    {{-- <div>
                        <label for="fijo">Fijo</label>
                        <select wire:model="form.fijo" id="fijo"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="Si">Sí</option>
                            <option value="No">No</option>
                        </select>
                    </div> --}}
                    <div>
                        <label for="paginaprincipal">Página Principal</label>
                        <select wire:model="form.paginaprincipal" id="paginaprincipal"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                            <option value="Si">Sí</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <div class="flex justify-center p-4">
                        <x-button icon="o-squares-plus" @click="$wire.save" class="btn-ghost btn-sm text-blue-500"
                            tooltip="Eliminar" wire:loading.attr="disabled" />
                    </div>
                </div>
                {{-- @if ($servicios) --}}
                @foreach ($servicios as $item)
                    <div class="grid
                            grid-cols-4 xs:grid-cols-2 gap-1 mb-2">
                        <input type="text" readonly
                            value="{{ $item->nombre . '/ ' . $item->dias . ' días/ $' . number_format($item->valor, 0, ',', '.') }}"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <input type="text" readonly
                            value="{{ $item->fijo == 'No' ? 'Puede eliminar' : 'No puede eliminar' }}"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <input type="text" readonly
                            value="{{ $item->paginaprincipal == 'No' ? 'No en Página Principal' : 'En página Principal' }}"
                            class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                        <div class="flex justify-center">
                            <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                                class="btn-ghost btn-sm text-red-500" tooltip="Eliminar" wire:loading.attr="disabled" />
                        </div>
                    </div>
                @endforeach
                {{-- @endif --}}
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
