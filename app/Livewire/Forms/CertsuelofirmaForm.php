<?php

namespace App\Livewire\Forms;

use App\Models\Certsuelofirma;
use App\Services\CertsuelofirmaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CertsuelofirmaForm extends Form
{
    #[Validate('required', as: 'Tipo de Solicitud',  message: 'El :attribute Es Obligatorio')]
    public $tipoSolicitud_id;
    #[Validate('required', as: 'Firma Autorizada',  message: 'El :attribute Es Obligatoria')]
    public $firmaAutorizada_id;

    public $editId = null;
    public ?Certsuelofirma $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipoSolicitud_id' => $this->tipoSolicitud_id,
            'firmaAutorizada_id' => $this->firmaAutorizada_id,
        ];

        $resp = CertsuelofirmaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setCertsuelofirma(?Certsuelofirma $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipoSolicitud_id = $modelItem->tipoSolicitud_id;
        $this->firmaAutorizada_id = $modelItem->firmaAutorizada_id;
    }
}
