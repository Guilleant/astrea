<div>


    <x-modal wire:model="openmodalcreate" title="Editor de contratos" personalWidth="{{ $personalWidth }}"
        class="backdrop-blur">
        <div class="m-4">
            <x-form wire:submit="save">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                    <x-input label="Nombre del contrato" wire:model="form.nombredocumento" inline />
                    <x-input label="Descripcion" wire:model="form.descripcion" inline />

                </div>
                <div>


                    <div class="editor">

                        @php
                            $config = [
                                'plugins' => 'autoresize',
                                'statusbar' => true,
                                'toolbar' =>
                                    'undo redo | quickimage quicktable | styles | bold italic | alignleft aligncenter alignright alignjustify ',
                            ];
                        @endphp
                        <x-editor wire:model="form.cuerpocontrato" :config="$config" label="Cuerpo del contrato"
                            hint="The full product description" />

                        <div id="partes-container" class="mx-6">
                            <div id="partes mx-8">
                                <p><b>Partes del contrato:</b></p>
                                <ul>
                                    <li> <input type="checkbox" id="Arrendador" wire:model.live="form.detalles"
                                            value="Arrendador" onchange="insert('Arrendador')">Arrendador
                                    </li>
                                    <li> <input type="checkbox" wire:model.live="form.detalles" id="Arrendatario"
                                            value="Arrendatario" onchange="insert('Arrendatario')">
                                        Arrendatario</li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Nommbre"
                                            value="Nommbre" onchange="insert('Nommbre')"> Nommbre del
                                        inmueble</li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Detalles"
                                            value="Detalles" onchange="insert('Detalles')"> Detalles
                                        del inmueble</li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Dirección"
                                            value="Dirección" onchange="insert('Dirección')"> Dirección
                                    </li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Duración"
                                            value="Duración" onchange="insert('Duración')"> Duración
                                        del contrato</li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Valor" value="Valor"
                                            onchange="insert('Valor')"> Valor del
                                        contrato</li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Depósito"
                                            value="Depósito" onchange="insert('Depósito')"> Depósito
                                    </li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Condiciones"
                                            value="Condiciones" onchange="insert('Condiciones')">
                                        Condiciones de uso</li>
                                    <li> <input type="checkbox" wire:model="form.detalles" id="Terminación"
                                            value="Terminación" onchange="insert('Terminación')">
                                        Terminación
                                        anticipada
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <input type="text" wire:model.live="form.detalles">
                    <br>
                    <div class="w-full mb-2">
                        <x-slot:actions>
                            <x-button label="Guardar contrato" icon="o-document-plus" class="btn-primary" type="submit"
                                spinner="save" />
                            <x-button label="Cancelar" icon="o-x-mark" class="btn-primary" spinner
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
                    editor.execCommand('mceInsertContent', false, '<span class="mceNonEditable"> ' + data + '[[ </span>');
                    editor.execCommand('mceInsertContent', false, ' Inserte el campo aquí ');
                    editor.execCommand('mceInsertContent', false, '<span class="mceNonEditable"> ]]</span>');

                    console.log('ckecked');
                } else {
                    console.log('un-ckecked');

                    var editor = tinymce.activeEditor;
                    var startTag = '<span class="mceNonEditable">' + data + '\\[\\[ </span>';
                    var endTag = '<span class="mceNonEditable"> \\]\\]</span>';
                    var content = editor.getContent();

                    // Encontrar las posiciones de las etiquetas de apertura y cierre
                    var startIndex = content.indexOf(startTag);
                    var endIndex = content.indexOf(endTag, startIndex) + endTag.length;

                    if (startIndex !== -1 && endIndex !== -1) {
                        // Remover el contenido insertado
                        var newContent = content.slice(0, startIndex) + content.slice(endIndex);
                        editor.setContent(newContent);
                    }
                    // Remover el contenido insertado
                  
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
