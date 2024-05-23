<?php

namespace App\Livewire\Forms;

use App\Models\documentoInmueble;
use App\Models\Inmueble;
use Livewire\Attributes\Validate;
use Livewire\Form;

use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;
use App\Services\InmuebleServices;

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

    public $galeria = [];
    public $rutadocumentos = [];

    public $estado = null;
    public $caracteristicas = [];
    






    public $editId = null;
    public ?Inmueble $modelItem = null;

    public function save($data)
    {
        $dir = uniqid();
        $imagenes = $data['imagenes'] ?? [];
        $documentos = $data['documentos'] ?? [];
        
        // Almacenar imágenes
        $resp['imagenes'] = [];

        foreach ($imagenes as $imagen) {
            $path = $imagen->store('public/inmuebles/'.$dir);
            $rutas['imagenes'][] = $path;
        }
     
        // Guardar documentos
        $resp['documentos'] = [];
        foreach ($documentos as $documento) {
            $path = $documento->store('public/inmuebles/'.$dir.'/documentos');
            $rutas['rutadocumentos'][] = $path;
        }


     #   dd($this->ciudad, $this->servicio, $this->categoria, $this->descripcion, $this->direccion, $rutas['imagenes'], $rutas['rutadocumentos']);

     $this->validate();

        $data = [
            'id' => $this->editId,
            'propietarioarrendatario_id' => 1, // Cambiar por el id del usuario logueado  auth()->id()
            'descripcion' => $this->descripcion,
            'direccion' => $this->direccion,
            'ciudad_id' => $this->ciudad,
            'servicio_id' => $this->servicio,
            'categoria_id' => $this->categoria,
            'galeria' =>  $rutas['imagenes'],
            'rutadocumentos' => $rutas['rutadocumentos']
            
        ];

        $resp = InmuebleServices::upsert($data);

        $this->reset(); 

        return $resp; 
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
        $this->galeria = $modelItem->galeria->collect();
        $this->rutadocumentos = documentoInmueble::where('inmueble_id', $modelItem->id)->get();
        $this->estado = 'edit';
    }
}
