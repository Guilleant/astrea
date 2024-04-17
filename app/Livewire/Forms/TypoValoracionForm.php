<?php

namespace App\Livewire\Forms;

use App\Models\TypoValoracion;
use App\Services\TypoValoracionServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TypoValoracionForm extends Form
{
    #[Validate('required', as: 'nombre del tipo de valoración',  message: 'El :attribute es obligatorio')]
    public $nombre;
    #[Validate('required', as: 'descripción del tipo de valoración',  message: 'la :attribute es obligatoria')]
    public $descripcion;

    public $editId = null;
    public ?TypoValoracion $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' =>$this->nombre,
            'descripcion' =>$this->descripcion
            
        ];

        $resp = TypoValoracionServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTypoValoracion(?TypoValoracion $tipovaloracion = null)
    {
        $this->modelItem = $tipovaloracion;
        $this->editId = $tipovaloracion->id;
        $this->nombre = $tipovaloracion->nombre;
        $this->descripcion = $tipovaloracion->descripcion;
        
    }
}
