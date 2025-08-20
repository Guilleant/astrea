<?php

namespace App\Livewire\Forms;

use App\Models\Vigencia;
use App\Services\VigenciaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class VigenciaForm extends Form
{
    #[Validate('required', as: 'Nombre del Vigencia',  message: 'El :attribute Es Obligatorio')]
    public $nombre;
public $fechaInicial;
public $fechaFinal;

    public $editId = null;
    public ?Vigencia $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
'fechaInicial' => $this->fechaInicial,
'fechaFinal' => $this->fechaFinal,
        ];

        $resp = VigenciaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setVigencia(?Vigencia $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
$this->fechaInicial = $modelItem->fechaInicial;
$this->fechaFinal = $modelItem->fechaFinal;
    }
}
