<?php

namespace App\Livewire\Forms;

use App\Models\Documento;
use App\Services\DocumentoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DocumentoForm extends Form
{
    #[Validate('required', as: 'Nombre del Documento',  message: 'El :attribute Es Obligatorio')]
    public $nombredocumento;
    public $descripcion;

    public $editId = null;
    public ?Documento $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombredocumento' => $this->nombredocumento,
            'descripcion' => $this->descripcion,
        ];

        $resp = DocumentoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setDocumento(?Documento $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombredocumento = $modelItem->nombredocumento;
        $this->descripcion = $modelItem->descripcion;
    }
}
