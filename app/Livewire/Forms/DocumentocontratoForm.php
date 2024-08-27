<?php

namespace App\Livewire\Forms;

use App\Models\contrato;
use App\Models\Documentocontrato;
use App\Services\DocumentocontratoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DocumentocontratoForm extends Form
{
    #[Validate('required', as: 'Contrato',  message: 'El :attribute Es Obligatorio')]
    public $contrato_id;
    #[Validate('required', as: 'Documento',  message: 'El :attribute Es Obligatorio')]
    public $documento_id;

    public $editId = null;
    // public ?Documentocontrato $modelItem = null;
    public ?contrato $modelItem = null;

    public $tienedocumentos = [];
    public $descripcions = [];

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'contrato_id' => $this->contrato_id,
            'documento_id' => $this->documento_id,
        ];

        $resp = DocumentocontratoServices::upsert($data);

        $this->reset('documento_id');

        return $resp;
    }

    public function setContrato(?contrato $modelItem = null)
    {
        $this->contrato_id = $modelItem->id;
    }
}
