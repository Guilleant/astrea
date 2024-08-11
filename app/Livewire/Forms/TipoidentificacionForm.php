<?php

namespace App\Livewire\Forms;

use App\Models\Tipoidentificacion;
use App\Services\TipoidentificacionServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TipoidentificacionForm extends Form
{
    #[Validate('required', as: 'Nombre del Tipoidentificacion',  message: 'El :attribute Es Obligatorio')]
    

    public $editId = null;
    public ?Tipoidentificacion $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            
        ];

        $resp = TipoidentificacionServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTipoidentificacion(?Tipoidentificacion $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        
    }
}
