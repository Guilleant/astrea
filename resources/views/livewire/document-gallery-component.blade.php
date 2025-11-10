<div class="space-y-4">
    <h3 class="text-lg font-semibold">
        {{-- {{ $ticketId ? 'Evidencias del Ticket' : ($trazabilidadId ? 'Evidencias de la trazabilidad' : '') }} --}}
        Elementos adjuntos
    </h3>

    <!-- Contenedor de la galería con barra de desplazamiento horizontal -->
    <div class="flex overflow-x-auto gap-4 p-2 border rounded-md max-h-60">
        <div class="flex gap-4">
            @foreach ($evidencias as $evidencia)
                <!-- Contenedor de cada evidencia -->
                <div class="flex-shrink-0 w-40">
                    @if (trim($evidencia->ruta) == '')
                        <!-- Si no hay ruta, mostrar un mensaje -->
                        <div class="w-full h-40 flex items-center justify-center bg-gray-200 rounded shadow">
                            <span class="text-gray-600">Archivo no disponible</span>
                        </div>
                    @else
                        @if (Str::endsWith(strtolower($evidencia->ruta), ['.png', '.jpg', '.jpeg', '.gif']))
                            <!-- Imagen -->
                            <img src="{{ Storage::url($evidencia->ruta) }}" alt="Document"
                                class="w-full h-40 object-cover rounded shadow cursor-pointer"
                                onclick="window.open('{{ Storage::url($evidencia->ruta) }}', '_blank')" />
                        @else
                            <!-- Documento no visualizable (icono) -->
                            <div class="w-full h-40 flex items-center justify-center bg-gray-200 rounded shadow cursor-pointer"
                                onclick="window.open('{{ Storage::url($evidencia->ruta) }}', '_blank')">
                                <span class="text-gray-600 text-2xl">
                                    📄
                                </span>
                            </div>
                        @endif
                    @endif

                    @hasanyrole('Super')
                        @if (trim($evidencia->ruta) != '')
                            <x-button icon="o-trash" @click="$wire.delete({{ $evidencia->id }})"
                                class="btn-ghost btn-sm text-red-500" tooltip="Eliminar" wire:loading.attr="disabled" />
                        @endif
                    @endhasanyrole
                </div>
            @endforeach
        </div>
    </div>

    <x-modal wire:model="openmodaldeleteevidencia" title="¿Desea Eliminar?" class="backdrop-blur">
        <div>Click "Cancelar" or presione ESC para salir.
        </div>

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.cancelDelete()" wire:loading.attr="disabled" />
            <x-button label="Confirmar" class="btn-ghost bg-error" wire:loading.attr="disabled"
                @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>
</div>
