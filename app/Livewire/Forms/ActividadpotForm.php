<?php

namespace App\Livewire\Forms;

use App\Models\Actividadpot;
use App\Services\ActividadpotServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ActividadpotForm extends Form
{
    #[Validate('required', as: 'Nombre del Actividadpot',  message: 'El :attribute Es Obligatorio')]
    public $articulo;
    public $tituloArticulo;
    public $nroNorma;
    public $tituloNorma;
    public $descripcionNorma;

    public $editId = null;
    public ?Actividadpot $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'articulo' => $this->articulo,
            'tituloArticulo' => $this->tituloArticulo,
            'nroNorma' => $this->nroNorma,
            'tituloNorma' => $this->tituloNorma,
            'descripcionNorma' => $this->descripcionNorma,
        ];

        $resp = ActividadpotServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setActividadpot(?Actividadpot $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->articulo = $modelItem->articulo;
        $this->tituloArticulo = $modelItem->tituloArticulo;
        $this->nroNorma = $modelItem->nroNorma;
        $this->tituloNorma = $modelItem->tituloNorma;
        $this->descripcionNorma = $modelItem->descripcionNorma;
    }
}
