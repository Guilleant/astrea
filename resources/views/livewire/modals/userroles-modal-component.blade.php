<div>
    <x-modal wire:model="openmodaluserroles"
        title="Roles de usuario {{ isset($form->modelItem) ? $form->modelItem->name : '' }}"
        personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col">
                        <span>Roles Asignados</span>
                        <div>
                            @foreach ($rolesuser as $item)
                                <div class="flex">
                                    <x-button icon="o-user-minus" @click="$wire.delete('{{ $item['name'] }}')" spinner
                                        class="btn-ghost btn-sm text-red-500" />
                                    <span class="pt-1">
                                        {{ $item['name'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <span>Asignar</span>
                        <div>
                            @foreach ($roles as $item)
                                <div class="flex">
                                    <x-button icon="o-user-plus" @click="$wire.add('{{ $item['name'] }}')" spinner
                                        class="btn-ghost btn-sm text-green-500" />
                                    <span class="pt-1">
                                        {{ $item['name'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" @click="$wire.cancel" spinner="save, cancel" />
                </x-slot:actions>
            </x-form>
        </div>
    </x-modal>
</div>
