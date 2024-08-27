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
    // #[Validate('required', as: 'matricula',  message: 'El número de :attribute es obligatorio')]
    // public $servicio;
    /*   #[Validate('required', as: 'canon',  message: 'El valor del :attribute es obligatorio')]
    public $canon;
    #[Validate('required', as: 'administracion',  message: 'El valor de :attribute es obligatorio')]
    public $administracion; */


    /*    #[Validate('required', as: 'categoría',  message: 'La :attribute es obligatorio')]
   public $categoria;
    #[Validate('required', as: 'categoría',  message: 'La :attribute es obligatorio')]
    public $descripcionHabitacion;
    #[Validate('required', as: 'categoría',  message: 'La :attribute es obligatorio')] */




    public $imagen;


    public $documentos = [];

    public  $galeria;
    public array $docs = [];

    public $caracteristicas = [];
    public $directorio;
    public $data = [];
    public $editId = null;
    public ?Inmueble $modelItem = null;
    public $documentosModificados = [];

    /*  public function save()
    {
        $this->validate();

        if ($this->imagen) {
            $path = $this->imagen->store('public/inmuebles/' . $this->directorio . '/galeria');
            $this->data['galeria'] = $path;
        }

        $this->documentos();

        $resp = InmuebleServices::upsert($this->data);
        $this->reset();
        return $resp;
    } */

    public function save()
    {


        if ($this->imagen) {
            $path = $this->imagen->store('public/inmuebles/' . $this->directorio . '/galeria');
            $this->data['galeria'] = $path;
        }

        $this->documentos();


        if ($this->documentosModificados) {
            $resp = InmuebleServices::update($this->data);

            return $resp;
        } else {
            $resp = InmuebleServices::upsert($this->data);
            return $resp;
        }


        # $this->reset();
        #   return $resp;
    }

    public function actualizarDocumentos()
    {
        $documentosActualizados = [];
        foreach ($this->documentos as $key => $documento) {
            if ($documento instanceof \Illuminate\Http\UploadedFile) {
                $path = $documento->store('public/inmuebles/' . $this->directorio . '/documentos');
                $documentosActualizados[] = $path;
            } else {
                $documentosActualizados[] = $documento;
            }
        }
        return  $this->data['documentos'] = implode(',', $documentosActualizados);
    }

    public function reemplazarDocumento($index)
    {
        $this->documentosModificados = true;
        dd($this->documentos);
    }

    public function info()
    {
        $this->data = [
            'id' => $this->editId,
            'propietarioarrendatario_id' => Auth::user()->id,
            'descripcion' => $this->descripcion,
            'direccion' => $this->direccion,
            'ciudad_id' => $this->ciudad,
            // 'servicio_id' => $this->servicio,
            'matriculainmobiliaria' => $this->matricula,/* 
            'canon' => $this->canon,
            'administracion' => $this->administracion,
 */
            /* 
            'categoria_id' => $this->categoria, */
        ];
        $this->directorio = uniqid();
        return $this->data;
    }



    public function guardarFoto($imagen)
    {
        $this->imagen = $imagen;
        return $this->imagen;
    }

    public function documentos()
    {

        if ($this->documentosModificados) {

            foreach ($this->documentos as $key => $value) {

                dump($value->rutadocumentos);
                $dir = substr($value->rutadocumentos, 0, 7);
            }


            /*  foreach ($this->documentosModificados as $key => $documento) {
                $path = $documento->store('public/inmuebles/' . $this->directorio . '/documentos');
                $this->docs[$key] = $path;
                $this->data['documentos'] = $this->docs;
            } */
        } else {
            rules([
                'documentos.*' => 'required|mimes:pdf,doc,docx|max:10240',
            ]);
            if ($this->validate()) {

                foreach ($this->documentos as $key => $documento) {
                    $path = $documento->store('public/inmuebles/' . $this->directorio . '/documentos');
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
        // $this->servicio = $modelItem->servicio_id;
        $this->matricula = $modelItem->matriculainmobiliaria;
        /*   $this->canon = $modelItem->canon;
        $this->administracion = $modelItem->administracion; */
        $this->galeria = $modelItem->galeria->toArray();

        /* 
        $this->categoria = $modelItem->categoria_id; 
        $this->imagenes = $modelItem->galeria->toArray();*/
        $this->documentos = documentoInmueble::where('inmueble_id', $modelItem->id)->get();
    }
}
