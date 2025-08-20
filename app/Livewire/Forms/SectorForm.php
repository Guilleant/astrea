<?php

namespace App\Livewire\Forms;

use App\Models\Sector;
use App\Services\SectorServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SectorForm extends Form
{
    #[Validate('required', as: 'Nombre del Sector',  message: 'El :attribute Es Obligatorio')]
    public $nombreSector;
    public $descripcionSector;
    public $subSector;
    public $db_dia;
    public $db_noche;

    public $editId = null;
    public ?Sector $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombreSector' => $this->nombreSector,
            'descripcionSector' => $this->descripcionSector,
            'subSector' => $this->subSector,
            'db_dia' => $this->db_dia,
            'db_noche' => $this->db_noche,
        ];

        $resp = SectorServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setSector(?Sector $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombreSector = $modelItem->nombreSector;
        $this->descripcionSector = $modelItem->descripcionSector;
        $this->subSector = $modelItem->subSector;
        $this->db_dia = $modelItem->db_dia;
        $this->db_noche = $modelItem->db_noche;
    }
}
