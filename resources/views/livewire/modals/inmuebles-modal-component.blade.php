<div>
    <x-modal wire:model="openmodalcreate" personalWidth="{{ $personalWidth }}" class="backdrop-blur">
        <div class="m-4">

            <div class="p-6 rounded-lg shadow-md flex justify-center items-center">

                <div class="w-full max-w-3xl">


                    <div class="grid">

                        <div class="grid-1">
                            @if ($step == 1)
                                <h2 class="text-2xl font-semibold mb-6">Información del inmueble imágenes</h2>
                                <x-form wire:submit="info">
                                    <div class="grid grid-cols-1 gap-6 mb-6">
                                        <x-input label="Descripción del inmueble" class="py-2 px-4 rounded-md w-full"
                                            wire:model="form.descripcion" />
                                        <x-input label="Dirección del inmueble" class="py-2 px-4 rounded-md w-full"
                                            wire:model="form.direccion" />
                                        <x-input label="Número de matricula" class="py-2 px-4 rounded-md w-full"
                                            wire:model="form.matricula" />
                                        <x-input label="Canon de arrendamiento" class="py-2 px-4 rounded-md w-full"
                                            wire:model="form.canon" />
                                        <x-input label="Canon de administración" class="py-2 px-4 rounded-md w-full"
                                            wire:model="form.administracion" />
                                        <x-select label="Tipo de servicio" :options="$servicios"
                                            wire:model="form.servicio" />
                                        <x-select label="Ciudad" :options="$ciudades" wire:model="form.ciudad" />
                                        <x-select label="Categoría" :options="$categorias" wire:model="form.categoria" />
                                        {{-- <div class="flex mx-auto gap-4">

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
                                                label="Siguiente" type="submit" spinner="save" />
                                        </x-slot:actions>
                                </x-form>
                        </div>
                        @endif
                        <style>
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
                        
                        @if ($step == 2)
                            <h2 class="text-2xl font-semibold mb-6">Galería de imágenes</h2>
                            <x-form wire:submit.live="fotos">
                                <div class="grid grid-cols-1 gap-6 mb-6">
                                    <input type="file" wire:model="form.imagenes" multiple>
                                    <div class="mt-4 custom-grid">
                                        @if ($form->editId)
                                            @foreach ($form->imagenes as $index => $image)
                                                @php
                                                    $image = substr($image, 7);
                                                @endphp
                                                <div>
                                                    <img src="{{ asset('storage/' . $image)  }}" alt="Image">
                                                    <button wire:click="removeImageEdit({{ $index }})">Eliminar</button>
                                                </div>
                                            @endforeach
                                        @else
                                            @foreach ($form->imagenes as $index => $image)
                                                <div>
                                                    <img src="{{ $image->temporaryUrl() }}" alt="Image">
                                                    <button wire:click="removeImage({{ $index }})">Eliminar</button>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                        
                                <x-slot:actions>
                                    <x-button
                                        class="btn-outline bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Cancelar" @click="$wire.cancel" />
                                    <x-button
                                        class="btn-secondary bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Anterior" wire:click="prev" spinner="save" />
                                    <x-button
                                        class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                        label="Siguiente" type="submit" spinner="save" />
                                </x-slot:actions>
                            </x-form>
                        @endif
                        
                @if ($step == 3)
                    <h2 class="text-2xl font-semibold mb-6">Documentación del inmueble </h2>
                    <x-form wire:submit="CargarDocumentos">
                        <div class="grid grid-cols-1 gap-6 mb-6">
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
                                label="Anterior" wire:click="prev" spinner="save" />
                            <x-button
                                class="btn-primary bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded mx-2"
                                label="Finalizar" type="submit" spinner="save" />
                        </x-slot:actions>
                    </x-form>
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
