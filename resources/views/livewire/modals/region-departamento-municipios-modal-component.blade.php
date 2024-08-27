<div>
    <x-modal wire:model="openmodalcreate" title="Ciudades" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <x-input inline label="Nombre" wire:model="form.nombre_municipio" disabled />
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <x-input inline label="Retribución" wire:model="form.retribucion" />
                    </div>

                    <div class="col-span-2">
                        <x-textarea label="Descripción" wire:model="form.descripcion" rows="3" inline />
                    </div>
                    <div class="col-span-2">
                        <label for="imagen">Imagen de la ciudad</label>
                        @if ($form->imagen)
                            <div class="flex flex-col md:flex-row gap-3 mb-2">
                                @if (is_object($form->imagen) && method_exists($form->imagen, 'temporaryUrl'))
                                    <img src="{{ $form->imagen->temporaryUrl() }}" alt="{{ $form->retribucion }}"
                                        class="w-40 h-40 rounded-md">
                                @else
                                    <img src="{{ asset('storage/' . $form->imagen) }}" alt="{{ $form->retribucion }}"
                                        class="w-40 h-40 rounded-md">
                                @endif
                                <x-button type="button" wire:click="updateImage" @class([
                                    'btn-sm mt-auto mr-auto',
                                    'btn-warning text-white' => !$editImage,
                                    'text-white' => $editImage,
                                ])>
                                    {{ $editImage == true ? 'Cancelar' : 'Actualizar imagen' }}
                                </x-button>
                            </div>
                        @endif

                        @if ($editImage == true)
                            <input id="imagen" type="file" wire:model="form.imagen"
                                accept="image/jpg,webp,png,avif">
                        @endif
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
