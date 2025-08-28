<div>
    <!-- HEADER -->
    <x-header title="Suelos" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <div class="flex flex-col gap-4 sm:flex-row justify-end">
                <div>
                    <x-input placeholder="Buscar..." wire:model.live.debounce="search" clearable
                        icon="o-magnifying-glass" />
                </div>

                <div>
                    <x-select label="" :options="$items" wire:model.live.debounce="numItems" />
                </div>

            </div>
        </x-slot:middle>
        {{-- <x-slot:actions>
            <x-button label="Filtrar" @click="$wire.drawer = true" responsive icon="o-funnel" />
        </x-slot:actions> --}}
    </x-header>

    <!-- TABLE  -->
    <x-card>
        {{-- <x-button label="Nuevo" icon="o-document-plus" class="btn-primary" @click="$wire.openModalCreate()"
            wire:loading.attr="disabled" /> --}}

        <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>
            @scope('actions', $item)
                <div class="flex justify-items-end">
                    @hasanyrole('Super')
                        <x-button icon="o-pencil-square" @click="$wire.openModalCreate({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-green-500" tooltip="Editar" wire:loading.attr="disabled" />
                    @endhasanyrole

                    @if ($this->puedeResponder($item->id))
                        <x-button icon="o-clipboard-document-check" link="{{ route('respondersuelos', $item['id']) }}"
                            class="btn-ghost btn-sm text-green-500" tooltip="Responder" wire:loading.attr="disabled" />
                    @endif

                    @if ($this->isAprobado($item->id))
                        <x-button icon="o-printer" wire:click="generarCertificadoSuelo({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-green-500" tooltip="Certificado" wire:loading.attr="disabled" />
                    @endif

                    @hasanyrole('Super')
                        <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})"
                            class="btn-ghost btn-sm text-red-500" tooltip="Eliminar" wire:loading.attr="disabled" />
                    @endhasanyrole
                </div>
            @endscope

            @scope('cell_tiempo', $item)
                @if (!$item->respuesta)
                    {{ 'Creado ' . $item->created_at->diffForHumans() }}
                @else
                    {{ 'Respondido ' . $item->respuesta->created_at->diffForHumans() }}
                @endif
            @endscope

            @scope('cell_respuesta', $item)
                @if ($item->respuesta)
                    <x-badge value="{{ $item->respuesta->estado }}"
                        style="background-color: rgb(110 231 183 / var(--tw-bg-opacity, 1));" />
                @else
                    <x-badge value="En proceso" style="background-color: rgb(255 165 0 / var(--tw-bg-opacity, 1));" />
                @endif
            @endscope
        </x-table>
    </x-card>

    <!-- FILTER DRAWER -->
    <x-drawer wire:model="drawer" title="Filtros" right separator with-close-button class="lg:w-1/3">
        <x-input placeholder="Buscar..." wire:model.live.debounce="search" icon="o-magnifying-glass"
            @keydown.enter="$wire.drawer = false" />

        <x-slot:actions>
            <x-button label="Reiniciar" icon="o-x-mark" wire:click="clear" spinner />
            <x-button label="Hecho" icon="o-check" class="btn-primary" @click="$wire.drawer = false" />
        </x-slot:actions>
    </x-drawer>

    <x-modal wire:model="openmodaldelete" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" wire:loading.attr="disabled" />
            <x-button label="Confirmar" class="btn-ghost bg-error" wire:loading.attr="disabled"
                @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>

    @livewire('modals.suelos-modal-component', ['openmodalcreatesuelo' => $openmodalcreatesuelo, 'idEditsuelo' => $idEditsuelo], key($idmodalcreate))

    {{-- <a id="pdfLink" href="" target="_blank" style="display:none;"></a> --}}

</div>

@push('js')
    {{-- <script>
        document.addEventListener("livewire:initialized", () => {
            Livewire.on('open-pdf', (payload) => {
                let link = document.getElementById('pdfLink');
                let fileUrl = payload.url; // 👈 más claro
                link.setAttribute('href', fileUrl);
                console.log("atributo href:", link.getAttribute('href'));
                link.click();
            });
        });

        // window.addEventListener('open-pdf', event => {
        //     window.open(event.detail.url, '_blank');
        // });
    </script> --}}
@endpush
