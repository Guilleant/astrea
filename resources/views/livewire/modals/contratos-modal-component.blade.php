<div>
    <x-modal wire:model="openmodalcreate" title="Editor de contratos" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                    <x-input inline label="Nombre del contrato" wire:model="form.nombrecontrato" inline />
                    <x-input inline label="Descripción" wire:model="form.descripcion" inline />

                </div>
                <div>


                    <div class="editor">

                        @php
                            $config = [
                                'plugins' => 'autoresize',
                                'entity_encoding' => 'raw',
                                'statusbar' => true,
                                'toolbar' =>
                                    'undo redo | quickimage quicktable | styles | bold italic | alignleft aligncenter alignright alignjustify ',
                            ];

                        @endphp
                        <x-editor wire:model="form.cuerpocontrato" :config="$config" label="Cuerpo del contrato" />

                        <div id="partes-container" class="mx-6">
                            <div id="partes mx-8">
                                <p><b>Partes del contrato:</b></p>

                                @if ($form->modelItem)
                                    @php

                                        $cuerpoContrato = $form->modelItem->cuerpocontrato;
                                        preg_match_all('/\[\[(.*?)\]\]/', $cuerpoContrato, $matches);
                                        $variables = $matches[1];

                                        echo '<ul>';

                                        foreach ($variables as $variable) {
                                            echo '
                                            <li> <input type="checkbox" id="' .
                                                $variable .
                                                '" wire:model="form.detalles"value="' .
                                                $variable .
                                                '" 
                                                onchange="insert(' .
                                                $variable .
                                                ')" checked>' .
                                                $variable .
                                                '
                                            </li>';
                                        }
                                        echo '</ul>';
                                    @endphp
                                @else
                                    <ul>
                                        <li> <input type="checkbox" id="Nombre del inmueble" wire:model="form.detalles"
                                                value="Nombre del inmueble" onchange="insert('Nombre del inmueble')">
                                            Nombre del inmueble
                                        </li>
                                        <li> <input type="checkbox" id="Dirección del inmueble"
                                                wire:model="form.detalles" value="Dirección del inmueble"
                                                onchange="insert('Dirección del inmueble')">
                                            Dirección del inmueble
                                        </li>

                                        <li> <input type="checkbox" id="Número de matrícula" wire:model="form.detalles"
                                                value="Número de matrícula" onchange="insert('Número de matrícula')">
                                            Número
                                            de matrícula
                                        </li>
                                        <li> <input type="checkbox" id="Arrendador" wire:model="form.detalles"
                                                value="Arrendador" onchange="insert('Arrendador')"> Arrendador
                                        </li>
                                        <li> <input type="checkbox" id="Documento arrendador" wire:model="form.detalles"
                                                value="Documento arrendador" onchange="insert('Documento arrendador')">
                                            Documento arrendador
                                        </li>
                                        <li> <input type="checkbox" wire:model="form.detalles" id="Arrendatario"
                                                value="Arrendatario" onchange="insert('Arrendatario')">
                                            Arrendatario</li>
                                        <li> <input type="checkbox" wire:model="form.detalles"
                                                id="Documento arrendatario" value="Documento arrendatario"
                                                onchange="insert('Documento arrendatario')">
                                            Documento
                                            arrendatario</li>
                                        <li> <input type="checkbox" wire:model="form.detalles" id="Duración"
                                                value="Duración" onchange="insert('Duración')"> Duración
                                            del contrato</li>
                                        <li> <input type="checkbox" wire:model="form.detalles" id="Fecha de inicio"
                                                value="Fecha de inicio" onchange="insert('Fecha de inicio')">
                                            Fecha de inicio</li>

                                        <li> <input type="checkbox" wire:model="form.detalles" id="Fecha de vencimiento"
                                                value="Fecha de vencimiento" onchange="insert('Fecha de vencimiento')">
                                            Fecha de vencimiento</li>


                                        <li> <input type="checkbox" wire:model="form.detalles" id="Valor del contrato"
                                                value="Valor del contrato" onchange="insert('Valor del contrato')">
                                            Valor
                                            del
                                            contrato</li>
                                        <li> <input type="checkbox" wire:model="form.detalles"
                                                id="Valor de administración" value="Valor de administración"
                                                onchange="insert('Valor de administración')"> Valor de
                                            administración</li>

                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="w-full mb-2">
                        <x-slot:actions>
                            <x-button label="Guardar contrato" icon="o-document-plus" class="btn-primary" type="submit"
                                wire:loading.attr="disabled" />
                            <x-button label="Cancelar" icon="o-x-mark" class="btn-primary" wire:loading.attr="disabled"
                                @click="$wire.cancel" />
                        </x-slot:actions>
                    </div>
            </x-form>
        </div>
        <script>
            function insert(data) {

                var item = document.getElementById(data);

                if (item.checked) {
                    var editor = tinymce.activeEditor;
                    editor.execCommand('mceInsertContent', false, '<span class="mceNonEditable"> [[' + data + ']]</span>');
                }
            }
        </script>

        <style>
            .editor {
                width: 100%;
                display: flex;
                justify-content: space-around;
            }

            .tox-tinymce {
                height: 490px !important;
                width: 900px;
                overflow-y: scroll;
            }

            /* Estilos para pantallas pequeñas (móvil) */
            @media screen and (max-width: 768px) {

                .editor {
                    display: block;
                }

                .tox-tinymce {
                    width: 380px !important;
                }
            }
        </style>
</div>
</x-modal>


</div>
