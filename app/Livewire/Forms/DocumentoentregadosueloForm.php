<?php

namespace App\Livewire\Forms;

use App\Models\Documentoentregadosuelo;
use App\Services\DocumentoentregadosueloServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DocumentoentregadosueloForm extends Form
{
    #[Validate('required', as: 'Nombre del Documentoentregadosuelo',  message: 'El :attribute Es Obligatorio')]
    public $suelo_id;
public $rutaDocumentoEntregado;

    public $editId = null;
    public ?Documentoentregadosuelo $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'suelo_id' => $this->suelo_id,
'rutaDocumentoEntregado' => $this->rutaDocumentoEntregado,
        ];

        $resp = DocumentoentregadosueloServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setDocumentoentregadosuelo(?Documentoentregadosuelo $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->suelo_id = $modelItem->suelo_id;
$this->rutaDocumentoEntregado = $modelItem->rutaDocumentoEntregado;
    }
}
