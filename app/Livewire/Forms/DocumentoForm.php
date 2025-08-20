<?php

namespace App\Livewire\Forms;

use App\Models\Documento;
use App\Services\DocumentoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DocumentoForm extends Form
{
    #[Validate('required', as: 'Nombre del Documento',  message: 'El :attribute Es Obligatorio')]
    public $nombreDocumento;
    #[Validate('required', as: 'Abreviatura del Documento',  message: 'El :attribute Es Obligatorio')]
    public $abreviaturaDocumento;
    public $descripcionDocumento;

    public $editId = null;
    public ?Documento $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombreDocumento' => $this->nombreDocumento,
            'abreviaturaDocumento' => $this->abreviaturaDocumento,
            'descripcionDocumento' => $this->descripcionDocumento,
        ];

        $resp = DocumentoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setDocumento(?Documento $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombreDocumento = $modelItem->nombreDocumento;
        $this->abreviaturaDocumento = $modelItem->abreviaturaDocumento;
        $this->descripcionDocumento = $modelItem->descripcionDocumento;
    }
}
