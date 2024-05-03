<div>
    <div class="alert">
        <script>
            document.addEventListener('editor', (event) => {
                document.getElementById('editor-container').style.display = 'block';
                iniciarEditor(event.detail);
            })
             function cerrar(){
                document.getElementById('editor-container').style.display = 'none';
                window.location.reload();
            }
        </script>
    </div>

    <!-- HEADER -->
    <x-header title="Contratos" separator progress-indicator>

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
        <x-slot:actions>
            <x-button label="Filtrar" @click="$wire.drawer = true" responsive icon="o-funnel" />
        </x-slot:actions>
    </x-header>

    <!-- TABLE  -->
    <x-card>
        <x-button label="Nuevo" icon="o-document-plus" class="btn-primary" @click="$wire.openModalCreate()" />

        <x-table :headers="$headers" :rows="$rows" :sort-by="$sortBy" with-pagination>
            @scope('actions', $item)
                <div class="flex justify-items-end">
                    <x-button icon="o-pencil-square" @click="$wire.edit({{ $item['id'] }})" spinner
                        class="btn-ghost btn-sm text-green-500" />

                    <x-button icon="o-trash" @click="$wire.delete({{ $item['id'] }})" spinner
                        class="btn-ghost btn-sm text-red-500" />
                </div>
            @endscope
        </x-table>
    </x-card>
 {{--    <script>
        function iniciarEditor() {
            tinymce.init({
                selector: '#myTextarea',
                width: 1000,
                height: 650,
                plugins: [
                    'advlist', 'autolink', 'link', 'image', 'lists', 'charmap', 'preview', 'anchor',
                    'pagebreak',
                    'searchreplace', 'wordcount', 'visualblocks', 'visualchars', 'code', 'fullscreen',
                    'insertdatetime',
                    'media', 'table', 'emoticons', 'help'
                ],
                toolbar: 'undo redo | styles | bold italic | alignleft aligncenter alignright alignjustify | ' +
                    'bullist numlist outdent indent   ',
                menu: {
                    favs: {
                        title: 'My Favorites',
                        items: ' searchreplace '
                    }
                },
                menubar: 'favs file edit view insert format tools ',
                content_css: 'css/content.css',
                noneditable_class: 'mceNonEditable',

            });
            console.log('iniciado el editor');
        }

        function insert(data) {
            tinymce.get('myTextarea').insertContent(data);
            console.log(data);
        }


        function save() {
            var editor = tinymce.get('myTextarea');
            if (editor) {
                var contenido = editor.getContent();
                console.log(contenido);
            } else {
                console.log("El editor no está inicializado en el elemento '#myTextarea'");
            }
        }
    </script>


    <div class="w-full" id="editor-container">
        <dialog class="modal backdrop-blur modal-open !animate-none">
            <x-card class="w-3/4" style="width: 65%; height: 90%;">



                <div>
                    <h3 style=" font-size: 20px; text-align: center; text-transform: uppercase; margin-bottom: 15px; ">
                        <b>Editor de contrato</b>
                        <b>{{ $editor }}</b>
                    </h3>

                    <div style=" display: flex; justify-content: space-around;">

                        <textarea id="myTextarea" style="display: flex; ">

                            <h3 class="mceNonEditable" style=" text-transform: uppercase;
                            text-align: center;">
                            <b> {{ $contrato?->nombredocumento }}</b>
                            </h3>

                            <p>{{ $contrato?->cuerpocontrato }}</p>
                        
                        </textarea>



                        <div id="partes-container" style="margin-left: 20px;">
                            <div id="partes mx-8">
                                <p><b>Partes del contrato:</b></p>
                                <ul>
                                    <li> <input type="checkbox" id="Arrendador" onchange="insert('Arrendador')" >Arrendador</li>
                                    <li> <input type="checkbox" id="Arrendatario" onchange="insert('Arrendatario')" > Arrendatario</li>
                                    <li> <input type="checkbox" id="Nommbre" onchange="insert('Nommbre')" > Nommbre del inmueble</li>
                                    <li> <input type="checkbox" id="Detalles" onchange="insert('Detalles')" > Detalles del inmueble</li>
                                    <li> <input type="checkbox" id="Dirección" onchange="insert('Dirección')" > Dirección</li>
                                    <li> <input type="checkbox" id="Duración" onchange="insert('Duración')" > Duración del contrato</li>
                                    <li> <input type="checkbox" id="Valor" onchange="insert('Valor')" > Valor del contrato</li>
                                    <li> <input type="checkbox" id="Depósito" onchange="insert('Depósito')" > Depósito</li>
                                    <li> <input type="checkbox" id="Condiciones" onchange="insert('Condiciones')" > Condiciones de uso</li>
                                    <li> <input type="checkbox" id="Terminación" onchange="insert('Terminación')"> Terminación
                                        anticipada
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <br>
                <x-button label="Guardar contrato" icon="o-document-plus" class="btn-primary" spinner
                    onclick="save()" />
                <x-button label="Cerrar editor" icon="o-document-plus" class="btn-primary" spinner
                    onclick="cerrar()" />

            </x-card>

        </dialog>


    </div>
 --}}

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
            <x-button label="Cancelar" @click="$wire.cancelDelete()" />
            <x-button label="Confirmar" class="btn-ghost bg-error" spinner @click="$wire.confirmDelete()" />
        </x-slot:actions>
    </x-modal>

    @livewire('modals.contratos-modal-component', ['openmodalcreate' => $openmodalcreate, 'idEdit' => $idEdit], key($idmodalcreate))
    <script>
        document.getElementById('editor-container').style.display = 'none';
    </script>

</div>
