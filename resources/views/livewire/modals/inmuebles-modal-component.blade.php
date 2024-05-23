<div>
    <x-modal wire:model="openmodalcreate" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">

            <div class="p-6 rounded-lg shadow-md flex justify-center items-center">

                <div class="w-full max-w-3xl">+


                    <div class="grid">

                        <div class="grid-1">
                            <h2 class="text-2xl font-semibold mb-6">Crear Nuevo Inmueble</h2>

                            <x-steps wire:model="step" class="gap-6 mb-6">

                                <br><br>
                                {{-- INFORMACIÓN BÁSICA --}}
                                <x-form wire:submit="save">
                                    <x-step step="1" text="Información básica">

                                        <div class="grid grid-cols-1 gap-6 mb-6">
                                            <x-input label="Descripción del inmueble" wire:model="form.descripcion" />
                                            <x-input label="Dirección del inmueble" wire:model="form.direccion" />
                                            <x-select label="Tipo de servicio" :options="$servicios"
                                                wire:model="form.servicio" />
                                            <x-select label="Ciudad" :options="$ciudades" wire:model="form.ciudad" />
                                            <x-select label="Categoría" :options="$categorias" wire:model="form.categoria" />
                                            {{-- <div class="flex mx-auto gap-4">

                                                @foreach ($caracteristicas as $item)
                                                    <x-input label="{{ $item->nombre }}" wire:model="form.caracteristicas" class="w-32 mx-2" />
                                                @endforeach
                                            </div> --}}

                                        </div>
                                        <div class="w-full justify-center items-center flex">
                                            <x-button
                                                class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                                label="Cancelar" @click="$wire.cancel" />
                                            <x-button
                                                class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                                label="Siguiente" wire:click="next" />
                                        </div>
                                    </x-step>
                                    {{-- CARGA DE IMÁGENES --}}
                                    <x-step step="2" text="Imágenes">

                                        @php $config = ['guides' => false]; @endphp

                                        @if ($form->estado != null)


                                            <div class="grid grid-cols-3 gap-4">
                                                @foreach ($form->galeria as $index => $item)
                                                    @php
                                                        $imagen = substr($item, 7);
                                                    @endphp

                                                    <div class="relative">
                                                        <img src="{{ asset('storage/' . $imagen) }}"
                                                            alt="Imagen {{ $index + 1 }}" class="w-full h-auto"
                                                            style="height: 150px; width: 250px;">
                                                        <button wire:click="removeImage({{ $index }})"
                                                            class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center -mt-2 -mr-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <x-image-library wire:model="imagenes" wire:library="galeria"
                                                :preview="$galeria" label="Imágenes del inmueble" hint="Max 100Kb"
                                                :crop-config="$config" />

                                        @endif
                                        <br><br>
                                        <div class="w-full justify-center items-center flex">
                                            <x-button
                                                class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                                label="Cancelar" @click="$wire.cancel" />
                                            <x-button
                                                class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                                label="Anterior" wire:click="prev" />
                                            <x-button
                                                class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                                label="Siguiente" wire:click="next" />
                                        </div>

                                    </x-step>
                                    {{-- CARGA DE DOCUMENTOS --}}
                                    <x-step step="3" text="Documentos" class="bg-orange-500/20">

                                        @if ($form->estado != null)
                                            @php
                                                $num = 1;
                                            @endphp
                                            @foreach (json_decode($form->rutadocumentos, true) as $documento)
                                                @php
                                                    $enlaces = explode(',', $documento['rutadocumentos']);
                                                @endphp
                                                @foreach ($enlaces as $enlace)
                                                    @php
                                                        $link = substr($enlace, 7); // Eliminar 'public/' del inicio de la ruta
                                                    @endphp
                                                    <span>Documento {{ $num }} </span>
                                                    <x-button icon="o-document-minus" spinner
                                                        class="btn-ghost btn-sm text-blue-800">
                                                        <a href="{{ asset('storage/' . $link) }}" target="_blank">Ver
                                                            documento</span></a>
                                                    </x-button>
                                                    <x-button icon="o-trash" spinner
                                                        class="btn-ghost btn-sm text-red-500">
                                                        <a href="{{ asset('storage/' . $link) }}"
                                                            target="_blank">Eliminar
                                                            documento</span></a>
                                                    </x-button>
                                                    <br>
                                                    @php
                                                        $num++;
                                                    @endphp
                                                @endforeach
                                            @endforeach
                                        @else
                                            <div class="grid grid-cols-1 gap-6 mb-6">
                                                <x-file wire:model="documentos" label="Documento 1"
                                                    accept="application/pdf" />
                                                <x-file wire:model="documentos" label="Documento 2"
                                                    accept="application/pdf" />
                                                <x-file wire:model="documentos" label="Documento 3"
                                                    accept="application/pdf" />
                                            </div>
                                        @endif
                                        <br><br>

                                        <div class="w-full justify-center items-center flex">
                                            <x-button
                                                class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                                label="Cancelar" @click="$wire.cancel" />
                                            <x-button
                                                class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                                label="Anterior" wire:click="prev" />
                                            <x-button label="Guardar"
                                                class="btn-outline text-white font-bold py-2 px-4 rounded mx-2"
                                                type="submit" spinner="save" />
                                        </div>
                                    </x-step>
                                </x-form>
                            </x-steps>

                        </div>

                    </div>



                </div>
            </div>


    </x-modal>
    <style>
        .cropper-point {
            width: 10px !important;
            height: 10px !important;
        }

        .carousel-item {
            width: 150px !important;
        }

        .pswp img {
            width: 400px !important;
            height: 400px !important;
        }

        .pswp__zoom-wrap {
            transform-origin: 0px 0px;
            transform: translate3d(600px, 300px, 0px) scale3d(1, 1, 1);
        }
    </style>
</div>
