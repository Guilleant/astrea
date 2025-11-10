<?php

namespace App\Livewire\Forms;

use App\Models\Demandante;
use App\Services\DemandanteServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DemandanteForm extends Form
{
    #[Validate('required', as: 'Nombre del Demandante',  message: 'El :attribute Es Obligatorio')]
    public $tipodocumento_id;
public $numeroidentificacion;
public $nombre;
public $telefono;
public $email;

    public $editId = null;
    public ?Demandante $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipodocumento_id' => $this->tipodocumento_id,
'numeroidentificacion' => $this->numeroidentificacion,
'nombre' => $this->nombre,
'telefono' => $this->telefono,
'email' => $this->email,
        ];

        $resp = DemandanteServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setDemandante(?Demandante $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipodocumento_id = $modelItem->tipodocumento_id;
$this->numeroidentificacion = $modelItem->numeroidentificacion;
$this->nombre = $modelItem->nombre;
$this->telefono = $modelItem->telefono;
$this->email = $modelItem->email;
    }
}
