<div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <x-modal wire:model="openmodalcreate" personalWidth="7xl" class="backdrop-blur">

        <div class="flex justify-center items-center">
            <div class="w-full max-w-3xl">
                <div class="grid">
                    @if ($step == 1)
                        <div class="grid-1">
                            <x-form wire:submit="info">

                                <h2 class="text-2xl font-semibold mb-6">Información del inmueble</h2>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 ">

                                    <div class="col-span-2">
                                        <x-textarea label="Descripción del inmueble" wire:model="form.descripcion"
                                            placeholder="" hint="" rows="2" />
                                    </div>
                                    <x-input label="Dirección del inmueble" wire:model="form.direccion" />
                                    <x-input label="Número de matricula" wire:model="form.matricula" />
                                    {{-- <x-select label="Tipo de servicio" :options="$servicios" wire:model="form.servicio" /> --}}
                                    {{--  <x-select label="Ciudad" :options="$ciudades" wire:model="form.ciudad" inline /> --}}
                                    <x-choices-offline label="Ciudad" wire:model.live="form.ciudad" :options="$ciudades"
                                        single searchable />
                                </div>
                                {{--   @if ($form->ciudad)
                              
                                   <x-button label="Ubicar en el mapa" class="btn-primary" @click="window.location.href='{{route('maps')}}'"  />
                                @endif --}}
                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Siguiente" type="submit" wire:loading.attr="disabled" />
                                </x-slot:actions>
                            </x-form>
                        </div>
                    @endif

                    @if ($step == 2)
                        @if ($modelItem)
                            <div class="grid-1">
                                <x-form wire:submit.prevent="fotos">
                                    <div class="grid grid-cols-1 gap-6 mb-6">
                                        <h2 class="text-2xl font-semibold mb-6">Fotos cargadas</h2>
                                        <div class="flex flex-col gap-y-4">

                                            @if ($isEditingImage)
                                                @if ($nuevaImagen)
                                                    <img src="{{ $nuevaImagen->temporaryUrl() }}"
                                                        alt="Nueva imagen del inmueble"
                                                        class="w-full px-3 aspect-video max-w-sm">
                                                @endif

                                                <input type="file" wire:model="nuevaImagen" accept="image/*">
                                                @error('imagen')
                                                    <span class="error">{{ $message }}</span>
                                                @enderror
                                            @else
                                                <img src="{{ asset('storage/' . str_replace('public/', '', $imagen)) }}"
                                                    alt="Imagen del inmueble" class="w-full px-3 aspect-video max-w-sm">
                                                <x-button wire:click="updateImage()" label="Cambiar imagen"
                                                    class="mr-auto btn-sm bg-red-500 text-white transition-transform hover:scale-105" />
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
                                            label="Siguiente" type="submit" wire:loading.attr="disabled" />
                                    </x-slot:actions>
                                </x-form>
                            </div>
                        @else
                            <div class="grid-1">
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
                                                    class="aspect-video max-w-sm object-cover rounded">
                                                <button type="button" wire:click="removeImage"
                                                    class="mt-2 bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded">
                                                    Eliminar imagen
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
                                            label="Siguiente" type="submit" wire:loading.attr="disabled" />
                                    </x-slot:actions>
                                </x-form>
                            </div>
                        @endif
                    @endif
                    @if ($step == 3)
                        @if ($modelItem)
                            <div class="grid-1">
                                <x-form wire:submit="save({{ true }})">

                                    <div class="grid grid-cols-1 gap-2">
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
                                            <div class="flex items-center gap-x-3">
                                                <a href="{{ asset('storage/' . $item) }}" target="blank">Ver documento
                                                    {{ $key + 1 }}</a>

                                                @if ($editingDocument[$key] ?? false)
                                                    <input type="file"
                                                        wire:model="nuevosDocumentos.{{ $key }}"
                                                        accept="application/pdf,doc,docx">
                                                    @error('nuevosDocumentos.' . $key)
                                                        <span class="error">{{ $message }}</span>
                                                    @enderror
                                                @else
                                                    <x-button wire:click="updateDocument({{ $key }})"
                                                        label="Cambiar documento"
                                                        class="mr-auto btn-sm bg-red-500 text-white transition-transform hover:scale-105" />
                                                @endif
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
                            </div>
                        @else
                            <div class="grid-1">
                                <h2 class="text-2xl font-semibold mb-6">Documentación del inmueble </h2>
                                <x-form wire:submit="save">
                                    <div class="grid grid-cols-1 gap-2 ">
                                        <x-file wire:model="form.documentos" label="Documento 1"
                                            accept="application/pdf" />
                                        <x-file wire:model="form.documentos" label="Documento 2"
                                            accept="application/pdf" />
                                        <x-file wire:model="form.documentos" label="Documento 3"
                                            accept="application/pdf" />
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
                                            label="Finalizar" type="submit" wire:loading.attr="disabled" />
                                    </x-slot:actions>
                                </x-form>
                            </div>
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
    </style>
</div>
