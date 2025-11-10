<div>
    <x-modal wire:model="openmodalvertrazabilidad"
        title="Ver Trazabilidad {{ $dataTicket ? $dataTicket->numeroproceso : '' }}" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur" name="Algo">
        <div class="m-4">

            @php
                $pos = 1;
                $count = $trazabilidad->count();
            @endphp

            @if ($trazabilidad)
                @foreach ($trazabilidad as $item)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if ($pos == 1)
                            <x-timeline-item title="{{ $item->created_at }}" description="{{ $item->observacion }}"
                                first />
                        @elseif($pos < $count)
                            <x-timeline-item title="{{ $item->created_at }}" description="{{ $item->observacion }}" />
                        @elseif($pos == $count)
                            @if ($item->proceso->cerrado)
                                <x-timeline-item title="{{ $item->created_at }}"
                                    description="{{ $item->observacion }}" />
                            @else
                                <x-timeline-item title="{{ $item->created_at }}" pending last
                                    description="{{ $item->observacion }}" />
                            @endif
                        @endif
                        @php
                            $pos++;
                        @endphp
                        <x-button icon="o-eye" @click="$wire.viewEvidencias({{ $item->id }})"
                            class="btn-ghost btn-sm text-green-500" tooltip="Ver Evidencias"
                            wire:loading.attr="disabled" />
                    </div>
                @endforeach
            @endif

            @if ($viewEvid)
                @livewire('document-gallery-component', ['idEdit' => $trazabilidadId, 'modelo' => 'Evidenciaestadoproceso', 'campo' => 'rutaFirma'], key($idGalería))
            @endif

        </div>
    </x-modal>
</div>
