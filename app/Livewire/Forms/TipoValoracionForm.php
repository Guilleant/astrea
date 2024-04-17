<?php

namespace App\Livewire\Forms;

use App\Models\TipoValoracion;
use App\Services\TipoValoracionServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TipoValoracionForm extends Form
{
    #[Validate('required', as: 'nombre del tipo de valoración',  message: 'El :attribute es obligatorio')]
    public $nombre;
    #[Validate('required', as: 'descripción del tipo de valoración',  message: 'la :attribute es obligatoria')]
    public $descripcion;

    public $editId = null;
    public ?TipoValoracion $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' =>$this->nombre,
            'descripcion' =>$this->descripcion
            
        ];

        $resp = TipoValoracionServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTypoValoracion(?TipoValoracion $tipovaloracion = null)
    {
        $this->modelItem = $tipovaloracion;
        $this->editId = $tipovaloracion->id;
        $this->nombre = $tipovaloracion->nombre;
        $this->descripcion = $tipovaloracion->descripcion;
        
    }
}
