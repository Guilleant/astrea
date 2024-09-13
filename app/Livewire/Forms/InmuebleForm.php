<?php

namespace App\Livewire\Forms;

use App\Models\documentoInmueble;
use App\Models\Galeria;
use App\Models\Inmueble;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;
use App\Services\InmuebleServices;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;

use function Livewire\Volt\rules;

class InmuebleForm extends Form
{
    use WithFileUploads, WithMediaSync;

    #[Validate('required', as: 'descripción del inmueble',  message: 'La :attribute es obligatorio')]
    public $descripcion;
    #[Validate('required', as: 'dirección del inmueble',  message: 'La :attribute es obligatorio')]
    public $direccion;
    #[Validate('required', as: 'ciudad ',  message: 'La :attribute es obligatorio')]
    public $ciudad;
    #[Validate('required', as: 'servicio',  message: 'El :attribute es obligatorio')]
    public $matricula;

    /*    #[Validate('required', as: 'categoría',  message: 'La :attribute es obligatorio')]
    public $categoria;*/


    public $galeria;
    public $imagen;
    public $documentos = [];
    
    public array $docs = [];

    public $caracteristicas = [];
    public $directorio;
    public $data = [];
    public $editId = null;
    public ?Inmueble $modelItem = null;
    public $documentosModificados = false;
    public $isEdit = false;


    public function save($edit)
    {
        $this->isEdit = $edit;

        if ($this->imagen) {
            $path = $this->imagen
                ->storeAs('inmuebles/galeria', $this->directorio . '.' . $this->imagen->extension(), 'public');
            $this->data['galeria'] = $path;
        } else {
            $this->data['galeria'] = null;
        }

        $this->documentos();


        if ($this->isEdit) {
            $resp = InmuebleServices::update($this->data);

            return $resp;
        } else {
            $resp = InmuebleServices::upsert($this->data);
            return $resp;
        }
    }

    public function actualizarDocumentos()
    {
        $documentosActualizados = [];
        foreach ($this->documentos as $key => $documento) {
            if ($documento instanceof \Illuminate\Http\UploadedFile) {
                $path = $documento
                    ->storeAs('inmuebles/documentos',
                    $this->directorio . '/' . $documento->getClientOriginalName(),
                    'public'
                );
                $documentosActualizados[] = $path;
            } else {
                $documentosActualizados[] = $documento;
            }
        }
        return  $this->data['documentos'] = implode(',', $documentosActualizados);
    }

    public function info()
    {
        $this->data = [
            'id' => $this->editId,
            'propietarioarrendatario_id' => Auth::user()->id,
            'descripcion' => $this->descripcion,
            'direccion' => $this->direccion,
            'ciudad_id' => $this->ciudad,
            'matriculainmobiliaria' => $this->matricula,
            /* 'categoria_id' => $this->categoria, */
        ];
        $this->directorio = uniqid();
        return $this->data;
    }



    public function guardarFoto($imagen)
    {
        $this->imagen = $imagen;
    }

    public function guardarDocumento($documento, $key)
    {
        $this->documentos[$key] = $documento;
        $this->documentosModificados = true;
    }

    #TODO: Arreglar esta función para que funcione correctamente
    public function documentos()
    {
        if (!$this->documentosModificados) {

            foreach ($this->documentos as $key => $value) {
                $this->docs[$key] = $value->rutadocumentos;
                $this->data['documentos'] = $this->docs;
            }

        } else {
            rules([
                'documentos.*' => 'required|mimes:pdf,doc,docx|max:10240',
            ]);
            if ($this->validate()) {
                foreach ($this->documentos as $key => $documento) {
                    $path = $documento->storeAs(
                        'inmuebles/documentos',
                        $this->directorio . '/' . $documento->getClientOriginalName(),
                        'public'
                    );
                    $this->docs[$key] = $path;
                    $this->data['documentos'] = $this->docs;
                }
            }
        }
    }




    public function setInmueble(?Inmueble $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->descripcion = $modelItem->descripcion;
        $this->direccion = $modelItem->direccion;
        $this->ciudad = $modelItem->ciudad_id;
        $this->matricula = $modelItem->matriculainmobiliaria;
        // $this->galeria = $modelItem->galeria[0]->rutafoto;
        // $this->categoria = $modelItem->categoria_id;
        $this->documentos = documentoInmueble::where('inmueble_id', $modelItem->id)->get();
    }
}
