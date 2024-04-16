<?php

namespace App\Livewire\Forms;

use App\Models\Preferencia;
use App\Services\PreferenciaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PreferenciasForm extends Form
{
    #[Validate('required', as: 'Nombre del Preferenciass',  message: 'El :attribute Es Obligatorio')]
    

    public $editId = null;
    public ?Preferencia $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            
        ];

        $resp = PreferenciaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setPreferenciass(?Preferencia $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        
    }
}
