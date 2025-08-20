<?php

namespace App\Livewire\Forms;

use App\Models\Documentotiposolicitud;
use App\Services\DocumentotiposolicitudServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DocumentotiposolicitudForm extends Form
{
    #[Validate('required', as: 'Documento',  message: 'El :attribute Es Obligatorio')]
    public $documento_id;
    #[Validate('required', as: 'Tipo solicitud',  message: 'El :attribute Es Obligatorio')]
    public $tipoSolicitud_id;
    public $activoSN;

    public $editId = null;
    public ?Documentotiposolicitud $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => null,
            'documento_id' => $this->documento_id,
            'tiposolicitud_id' => $this->tipoSolicitud_id,
            'activoSN' => $this->activoSN,
        ];

        $resp = DocumentotiposolicitudServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setDocumentotiposolicitud(?Documentotiposolicitud $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->documento_id = $modelItem->documento_id;
        $this->tipoSolicitud_id = $modelItem->tipoSolicitud_id;
        $this->activoSN = $modelItem->activoSN;
    }
}
