<?php

namespace App\Livewire\Forms;

use App\Models\Evidenciaestadoproceso;
use App\Services\EvidenciaestadoprocesoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EvidenciaestadoprocesoForm extends Form
{
    #[Validate('required', as: 'Nombre del Evidenciaestadoproceso',  message: 'El :attribute Es Obligatorio')]
    public $estadoproceso_id;
public $ruta;

    public $editId = null;
    public ?Evidenciaestadoproceso $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'estadoproceso_id' => $this->estadoproceso_id,
'ruta' => $this->ruta,
        ];

        $resp = EvidenciaestadoprocesoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setEvidenciaestadoproceso(?Evidenciaestadoproceso $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->estadoproceso_id = $modelItem->estadoproceso_id;
$this->ruta = $modelItem->ruta;
    }
}
