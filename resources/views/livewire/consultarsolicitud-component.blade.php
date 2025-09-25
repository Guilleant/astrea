<div>
    <div class="flex justify-center items-start min-h-screen bg-base-200 px-4 mt-24">
        <div class="w-full max-w-4xl flex flex-col gap-6">
            <div class="w-full mt-4">
                <!-- HEADER -->
                <x-header title="Consultar Solicitudes de Recibos/Certificados de Uso de Suelos" separator
                    progress-indicator />

                <div class="flex justify-between flex-col gap-4 sm:flex-row mb-6">
                    <div>
                        <fieldset>
                            <div>
                                <input type="radio" id="huey" name="drone" value="1" checked
                                    wire:model.live.debounce="itemconsulta" />
                                <label for="huey">Recibo</label>
                            </div>

                            <div>
                                <input type="radio" id="dewey" name="drone" value="2"
                                    wire:model.live.debounce="itemconsulta" />
                                <label for="dewey">Cert. Uso</label>
                            </div>
                        </fieldset>
                    </div>

                    <div>
                        <x-input label="Nro. Identificación" wire:model="nroident" wire:blur="rows" clearable
                            icon="o-magnifying-glass" inline />
                    </div>

                    <div>
                        <x-input label="Buscar..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass"
                            inline />
                    </div>

                    <div>
                        <x-select label="" :options="$items" wire:model.live.debounce="numItems" />
                    </div>
                </div>

                <!-- TABLE  -->
                <x-card>
                    <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>
                        @scope('actions', $item)

                            <div class="flex justify-items-end">
                                @if ($item->respuesta)
                                    @if ($item->respuesta->estado == 'Entregado')
                                        <x-button icon="o-printer" wire:click="descargarRecibo({{ $item['id'] }})"
                                            class="btn-ghost btn-sm text-green-500" tooltip="Certificado"
                                            wire:loading.attr="disabled" />
                                    @endif
                                    @if ($item->respuesta->estado == 'Aprobado')
                                        <x-button icon="o-printer" wire:click="generarCertificadoSuelo({{ $item['id'] }})"
                                            class="btn-ghost btn-sm text-green-500" tooltip="Certificado"
                                            wire:loading.attr="disabled" />
                                    @endif
                                @endif
                            </div>
                        @endscope

                        @scope('cell_respuesta.estado', $item)
                            @if ($item->respuesta)
                                <x-badge value="{{ $item->respuesta->estado }}"
                                    style="background-color: rgb(110 231 183 / var(--tw-bg-opacity, 1));" />
                            @else
                                <x-badge value="En proceso"
                                    style="background-color: rgb(255 165 0 / var(--tw-bg-opacity, 1));" />
                            @endif
                        @endscope
                    </x-table>
                </x-card>
            </div>
        </div>
    </div>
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
