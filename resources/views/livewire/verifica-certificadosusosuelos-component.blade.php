<div>
    <div class="flex justify-center items-start min-h-screen bg-base-200 px-4 mt-24">
        <div class="w-full max-w-4xl flex flex-col gap-6">
            <div class="w-full mt-4">
                <!-- HEADER -->
                <x-header title="Verificación de Certificado de uso de suelos" separator progress-indicator>
                </x-header>

                <x-card>
                    @if ($respuesta)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-input inline label="Respuesta No." value="{{ $respuesta->id }}" :disabled="true" />
                            <x-input inline label="Establecimiento"
                                value="{{ $respuesta->suelo->establecimientoEvento->razonSocial_Evento }}"
                                :disabled="true" />
                            <x-input inline label="Dirección registrada"
                                value="{{ $respuesta->suelo->establecimientoEvento->direccionEstablecimiento_Evento }}"
                                :disabled="true" />
                            <x-input inline label="Area" value="{{ $respuesta->area->nombreArea }}"
                                :disabled="true" />
                            <x-textarea inline label="Uso Principal" :disabled="true">
                                {{ $respuesta->actividad->descripcionNorma }}
                            </x-textarea>
                            <x-textarea inline label="Uso Complementario" :disabled="true">
                                {{ $respuesta->cuadro->permitidos }}
                            </x-textarea>
                            <x-textarea inline label="Uso Restringido" :disabled="true">
                                {{ $respuesta->cuadro->condicionados }}
                            </x-textarea>
                            <x-textarea inline label="Uso Prohibido" :disabled="true">
                                {{ $respuesta->cuadro->altoImpacto }}
                            </x-textarea>
                            <x-input inline label="Solicitado por"
                                value="{{ $respuesta->suelo->solicitante->nombreSolicitante }}" :disabled="true" />
                            <x-input inline label="Identificado con"
                                value="{{ $respuesta->suelo->solicitante->tipoidentificacion->abreviaturaTipoIdentificacion . ' ' . $respuesta->suelo->solicitante->nombreSolicitante }}"
                                :disabled="true" />
                            <x-datepicker label="Fecha de expedición" wire:model="fecha" icon="o-calendar"
                                :disabled="true" />
                            <div>
                                @if ($respuesta->updated_at->lt(now()->subYear()))
                                    <span class="text-red-500">
                                        <x-icon name="o-exclamation-triangle"
                                            class="w-12 h-12 bg-red-500 text-black p-2 rounded-full" />
                                        Se ha vencido
                                    </span>
                                @else
                                    <span class="text-green-500">
                                        <x-icon name="o-check"
                                            class="w-12 h-12 bg-green-500 text-black p-2 rounded-full" />
                                        Se encuentra vigente
                                    </span>
                                @endif
                            </div>
                        </div>
                    @else
                        <x-header subtitle="El certificado de uso de Suelo No Encontrada" separator progress-indicator>
                        </x-header>
                    @endif
                </x-card>
            </div>
        </div>
    </div>
</div>
