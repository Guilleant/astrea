<div>
    <x-modal wire:model="openmodalcreate" personalWidth="{{ $personalWidth }}" class="backdrop-blur">

        <div class="flex justify-center items-center">

            <div class="w-full max-w-3xl">


                <div class="grid">

                    <div class="grid-1">
                        @if ($step == 1)
                            <x-form wire:submit="info">

                                <h2 class="text-2xl font-semibold mb-6">Información del inmueble</h2>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 ">

                                    <div class="col-span-2">
                                        <x-textarea label="Descripción del inmueble" wire:model="form.descripcion"
                                            placeholder="" hint="" rows="2" inline />
                                    </div>
                                    <x-input label="Dirección del inmueble" wire:model="form.direccion" />
                                    <x-input label="Número de matricula" wire:model="form.matricula" />
                                    <x-input label="Canon de arrendamiento" wire:model="form.canon" />
                                    <x-input label="Canon de administración" wire:model="form.administracion" />
                                    <x-select label="Tipo de servicio" :options="$servicios" wire:model="form.servicio" />
                                    <x-select label="Ciudad" :options="$ciudades" wire:model="form.ciudad" />
                                    {{--     <x-select label="Categoría" :options="$categorias" wire:model="form.categoria" />
                                  <div class="flex mx-auto gap-4">

                                    @foreach ($caracteristicas as $item)
                                        <x-input label="{{ $item->nombre }}" wire:model="form.caracteristicas" class="w-32 mx-2" />
                                    @endforeach
                                </div> --}}
                                    <x-slot:actions>
                                        <x-button
                                            class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                            label="Cancelar" @click="$wire.cancel" />
                                        <x-button
                                            class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                            label="Siguiente" type="submit" />
                                    </x-slot:actions>
                            </x-form>
                    </div>
                    @endif

                    @if ($step == 2)
                        @if ($modelItem)
                            <div class="grid grid-cols-1 gap-6 mb-6">
                                <h2 class="text-2xl font-semibold mb-6">Fotos cargadas</h2>
                                <div class="custom-grid">
                                  
                                    <img src="{{ asset('storage/'. substr($modelItem->galerias[0]['rutafoto'],7)) }}" alt="Stored Image" class="w-full">
                                   
                                </div>
                            </div>
                            <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-secondary bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Anterior" wire:click="prev" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Siguiente" wire:click="next" />
                                </x-slot:actions>
                        @else
                            <x-form wire:submit.prevent="fotos">
                                <div class="grid grid-cols-1 gap-6 mb-6">
                                    <div>
                                        <input type="file" wire:model="imagen" accept="image/*">
                                        @error('imagen')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mt-4">
                                        @if ($imagen)
                                            <h3>Vista previa:</h3>
                                            <img src="{{ $imagen->temporaryUrl() }}" alt="Image Preview"
                                                class="max-w-xs">
                                            <button type="button" wire:click="removeImage"
                                                class="mt-2 bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded">
                                                Eliminar imagen
                                            </button>
                                        @elseif ($imagenGuardada)
                                            {{ $imagenGuardada }}
                                            <h3>Imagen actual:</h3>
                                            <img src="{{ Storage::url($imagenGuardada) }}" alt="Stored Image"
                                                class="max-w-xs">
                                            <button type="button" wire:click="removeStoredImage"
                                                class="mt-2 bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded">
                                                Eliminar imagen guardada
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-secondary bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Anterior" wire:click="prev" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Siguiente" type="submit" />
                                </x-slot:actions>
                            </x-form>
                        @endif
                    @endif
                    @if ($step == 3)

                        @if ($modelItem)
                            <x-form wire:submit="save">

                                <div class="grid grid-cols-1 gap-2 ">
                                    <h2 class="text-2xl font-semibold mb-6">Documentos cargados</h2>

                                    @php
                                        $data = json_decode($modelItem->documentos, true);
                                        $rutadocumentos = $data[0]['rutadocumentos'];
                                        $documentos = explode(',', $rutadocumentos);
                                    @endphp
                                    @foreach ($documentos as $key => $item)
                                        @php
                                            $item = str_replace('public/', '', $item);
                                        @endphp
                                        <div class="flex items-center justify-between">
                                            <a href="{{ asset('storage/' . $item) }}" target="blank">Ver documento
                                                {{ $key + 1 }}</a>
                                           {{--  <x-file wire:model="form.documentosModificados"
                                                label="Remplazar {{ $key + 1 }}" accept="application/pdf" /> --}}
                                        </div>
                                    @endforeach
                                </div>

                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-secondary bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Anterior" wire:click="prev" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Finalizar" type="submit" />
                                </x-slot:actions>
                            </x-form>
                        @else
                            <h2 class="text-2xl font-semibold mb-6">Documentación del inmueble </h2>
                            <x-form wire:submit="save">
                                <div class="grid grid-cols-1 gap-2 ">
                                    <x-file wire:model="form.documentos" label="Documento 1" accept="application/pdf" />
                                    <x-file wire:model="form.documentos" label="Documento 2" accept="application/pdf" />
                                    <x-file wire:model="form.documentos" label="Documento 3" accept="application/pdf" />
                                </div>
                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-secondary  bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Anterior" wire:click="prev" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Finalizar" type="submit" />
                                </x-slot:actions>
                            </x-form>
                        @endif
                    @endif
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

        .custom-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .custom-grid img {
            height: 150px;
            width: 250px;
        }
    </style>
</div>
