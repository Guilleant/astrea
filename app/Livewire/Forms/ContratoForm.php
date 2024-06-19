<?php

namespace App\Livewire\Forms;

use App\Models\Contrato;
use App\Services\ContratoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContratoForm extends Form
{
    #[Validate('required', as: 'Nombre del Contrato',  message: 'El :attribute Es Obligatorio')]
    public $nombrecontrato;
    #[Validate('required', as: 'descripción del Contrato',  message: 'la :attribute Es Obligatorio')]
    public $descripcion;
    #[Validate('required', as: 'cuerpo del Contrato',  message: 'El :attribute Es Obligatorio')]
    public $cuerpocontrato;
  
    public $detalles = [];

    public $editId = null;
    public ?Contrato $modelItem = null;

    public function save()
    {
      # dd($this->cuerpocontrato);
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombrecontrato' => $this->nombrecontrato,
            'descripcion' => $this->descripcion,
            'cuerpocontrato' => $this->cuerpocontrato,
         

        ];

         $resp = ContratoServices::upsert($data);

        $this->reset();

        return $resp; 
    }

    public function setContrato(?Contrato $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombrecontrato = $modelItem->nombrecontrato;
        $this->descripcion = $modelItem->descripcion;
        $this->cuerpocontrato = $modelItem->cuerpocontrato;
      

    }
}
