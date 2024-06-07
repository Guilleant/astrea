<?php
namespace App\Livewire\Forms;

use App\Models\documentoInmueble;
use App\Models\Inmueble;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;
use App\Services\InmuebleServices;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;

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
    public $servicio;
    #[Validate('required', as: 'categoría',  message: 'La :attribute es obligatorio')]
    public $categoria;
  
    

    #[Rule(['imagenes.*' => 'image|max:5000'])]
    public array $imagenes = [];

    #[Rule('required|max:2000')]
    public $documentos = [];

    public array $galeria = [];
    public array $docs = [];

    public $caracteristicas = [];
    public $directorio;
    public $data = [];
    public $editId = null;
    public ?Inmueble $modelItem = null;

    public function save()
    {
        $this->validate();
        $resp = InmuebleServices::upsert($this->data);
        $this->reset();
        return $resp;
    }

    public function info()
    {
        $this->data = [
            'id' => $this->editId,
            'propietarioarrendatario_id' => 1,
            'descripcion' => $this->descripcion,
            'direccion' => $this->direccion,
            'ciudad_id' => $this->ciudad,
            'servicio_id' => $this->servicio,
            'categoria_id' => $this->categoria,
        ];

        return $this->data;
    }

    public function fotos()
    {
            

        $this->directorio = uniqid();

        foreach ($this->imagenes as $key => $imagen) {

            if ($imagen instanceof \Illuminate\Http\UploadedFile) {
                $path = $imagen->store('public/inmuebles/' . $this->directorio);
                $this->galeria[$key] = $path;
            } else {
                $this->galeria[$key] = $imagen; // Asumir que ya es una ruta de almacenamiento
            }

        }
      
        $this->data['galeria'] = $this->galeria;
        return $this->galeria;
    }

    public function documentos()
    {
        foreach ($this->documentos as $key => $documento) {
            $path = $documento->store('public/inmuebles/' . $this->directorio . '/documentos');
            $this->docs[$key] = $path;
        }
        $this->data['documentos'] = $this->docs;
        return $this->save();
    }

    public function deleteImage($key)
    {
        if (isset($this->imagenes[$key])) {
            unset($this->imagenes[$key]);
            $this->imagenes = array_values($this->imagenes);
        }
    }

    public function setInmueble(?Inmueble $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->descripcion = $modelItem->descripcion;
        $this->direccion = $modelItem->direccion;
        $this->ciudad = $modelItem->ciudad_id;
        $this->servicio = $modelItem->servicio_id;
        $this->categoria = $modelItem->categoria_id;
        $this->imagenes = $modelItem->galeria->toArray();
        $this->documentos = documentoInmueble::where('inmueble_id', $modelItem->id)->get();
    }
}
