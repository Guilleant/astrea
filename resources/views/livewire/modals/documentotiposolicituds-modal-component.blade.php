<div>
    <x-modal wire:model="openmodalcreatedoctiposolicitud"
        title="Documentos para {{ $tiposolicitud ? $tiposolicitud->nombreTipoSolicitud : 'Tipo de Solicitud' }}"
        personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="flex flex-col">
                        <span>Documentos Asignados</span>
                        <div>
                            @foreach ($docstipos as $item)
                                <div class="flex">
                                    <x-button icon="o-document-minus" @click="$wire.delete('{{ $item->id }}')"
                                        wire:loading.auttr="disabled" class="btn-ghost btn-sm text-red-500"
                                        tooltip="Eliminar" />
                                    <span class="pt-1">
                                        {{ $item->documento->nombreDocumento }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <span>Asignar</span>
                        <div>
                            @foreach ($documentos as $item)
                                <div class="flex">
                                    <x-button icon="o-document-plus" @click="$wire.add('{{ $item['id'] }}')"
                                        wire:loading.attr="disabled" class="btn-ghost btn-sm text-green-500"
                                        tooltip="Asignar" />
                                    <span class="pt-1">
                                        {{ $item['name'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" wire:loading.attr="disabled" />
                    {{-- <x-button label="Guardar" class="btn-primary" type="submit" wire:loading.attr="disabled" /> --}}
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
