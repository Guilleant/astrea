<div>
    <!-- HEADER -->
    <x-header title="Respuesta a Solicitus de Permiso de uso de Suelo" separator progress-indicator>
    </x-header>

    <x-card title="Documentos entregados" shadow separator>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($suelo->documentosEntregados as $item)
                <div>
                    <x-button label="Ver archivo"
                        @click="$wire.openmodalPreview('{{ $item['rutaDocumentoEntregado'] }}')" />
                </div>
            @endforeach
        </div>
    </x-card>

    <x-card title="Solicitud" subtitle="Establecimiento/Evento" shadow separator>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input inline label="Tipo Solicitud" value="{{ $suelo->tipoSolicitud }}" :disabled="true" />
            <x-input inline label="Establecimiento" value="{{ $suelo->establecimientoEvento->razonSocial_Evento }}"
                :disabled="true" />
            <x-input inline label="Tipo Identificación"
                value="{{ $suelo->establecimientoEvento->tipoidentificacion->nombreTipoIdentificacion }}"
                :disabled="true" />
            <x-input inline label="Identificación Representante"
                value="{{ $suelo->establecimientoEvento->identificacionRepresentante }}" :disabled="true" />
            <x-input inline label="Nombre Representante"
                value="{{ $suelo->establecimientoEvento->nombreRepresentante }}" :disabled="true" />
            <x-input inline label="Dirección"
                value="{{ $suelo->establecimientoEvento->direccionEstablecimiento_Evento }}" :disabled="true" />

        </div>
    </x-card>

    <x-card subtitle="Solicitante" shadow separator>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input inline label="Tipo Identificación"
                value="{{ $suelo->solicitante->tipoidentificacion->nombreTipoIdentificacion }}" :disabled="true" />
            <x-input inline label="Identificación" value="{{ $suelo->solicitante->nroIdentificacion }}"
                :disabled="true" />
            <x-input inline label="Nombre" value="{{ $suelo->solicitante->nombreSolicitante }}" :disabled="true" />
            <x-input inline label="Dirección" value="{{ $suelo->solicitante->ultimaDireccionSolicitante }}"
                :disabled="true" />
        </div>
    </x-card>

    <x-card subtitle="Predio" shadow separator>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-input inline label="Ref. Larga" value="{{ $suelo->predio->ref_larga }}" :disabled="true" />
            <x-input inline label="Ref. Corta" value="{{ $suelo->predio->ref_corta }}" :disabled="true" />
            <x-input inline label="Matrícula" value="{{ $suelo->predio->matricula }}" :disabled="true" />
            <x-input inline label="Dirección" value="{{ $suelo->predio->direccion }}" :disabled="true" />
            <x-input inline label="Destino" value="{{ $suelo->predio->destino->nombreDestino }}" :disabled="true" />
        </div>
    </x-card>

    <x-card title="Respuesta a Solicitud" shadow separator>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-checkbox label="¿Es un establecimiento?" right />
            <x-choices-offline label="Areas" wire:model="form.tipoSolicitud" :options="$areas" placeholder="Area ..."
                single searchable inline />
            <x-choices-offline label="Actividad del POT" wire:model="form.tipoSolicitud" :options="$actividades"
                placeholder="Area ..." single searchable inline />
            <x-choices-offline label="Cuadro de usos" wire:model="form.tipoSolicitud" :options="$cuadros"
                placeholder="Area ..." single searchable inline />
            <x-input inline label="Ref. Larga" value="{{ $suelo->predio->ref_larga }}" :disabled="true" />
            <x-input inline label="Ref. Corta" value="{{ $suelo->predio->ref_corta }}" :disabled="true" />
            <x-input inline label="Matrícula" value="{{ $suelo->predio->matricula }}" :disabled="true" />
            <x-input inline label="Dirección" value="{{ $suelo->predio->direccion }}" :disabled="true" />
            <x-input inline label="Destino" value="{{ $suelo->predio->destino->nombreDestino }}" :disabled="true" />
        </div>
    </x-card>

    <x-modal wire:model="modalPreview" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <x-slot:actions>
            @if ($metadata['mime'] === 'application/pdf')
                <embed id="visorPDF" src="{{ $rutadoc }}" frameborder="0" width="100%" height="400px">
            @elseif (str_contains($metadata['mime'], 'image/'))
                <img src="{{ $rutadoc }}" alt="Document"
                    class="w-full h-full object-cover rounded shadow cursor-pointer"
                    onclick="window.open('{{ $rutadoc }}', '_blank')" />
            @else
                <!-- Documento no visualizable (icono) -->
                <div class="w-full h-full flex items-center justify-center bg-gray-200 rounded shadow cursor-pointer"
                    onclick="window.open('{{ $rutadoc }}', '_blank')">
                    <span class="text-gray-600 text-2xl">
                        📄
                    </span>
                </div>
            @endif
            <x-button label="Cancel" @click="$wire.modalPreview = false" />
        </x-slot:actions>
    </x-modal>

</div>
