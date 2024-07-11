<?php

namespace App\Livewire\Forms;

use App\Models\Tipomovilidad;
use App\Services\TipomovilidadServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TipomovilidadForm extends Form
{
    #[Validate('required', as: 'Nombre del Tipomovilidad',  message: 'El :attribute Es Obligatorio')]
    public $nombre;
public $descripcion;

    public $editId = null;
    public ?Tipomovilidad $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
'descripcion' => $this->descripcion,
        ];

        $resp = TipomovilidadServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTipomovilidad(?Tipomovilidad $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
$this->descripcion = $modelItem->descripcion;
    }
}
