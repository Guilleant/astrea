<?php

namespace App\Livewire\Forms;

use App\Models\Cuentapropietario;
use App\Services\CuentapropietarioServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CuentapropietarioForm extends Form
{
    #[Validate('required', as: 'Nombre del Propietario',  message: 'El :attribute Es Obligatorio')]
    public $propietarioarrendatario_id = null;

    #[Validate('required', as: 'Numero de cuenta',  message: 'El :attribute Es Obligatorio')]
    public $numerocuentabancaria = null;

    #[Validate('required', as: 'Nombre del banco',  message: 'El :attribute Es Obligatorio')]
    public $banco_id = null;

    #[Validate('string', as: 'Campo activa',  message: 'El :attribute debe ser un texto')]
    public $activa = null;

    public $editId = null;
    public ?Cuentapropietario $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'propietarioarrendatario_id' => $this->propietarioarrendatario_id,
            'numerocuentabancaria' => $this->numerocuentabancaria,
            'banco_id' => $this->banco_id,
            'activa' => $this->activa,
        ];

        $resp = CuentapropietarioServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setCuentapropietario(?Cuentapropietario $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->propietarioarrendatario_id = $modelItem->propietarioarrendatario_id;
        $this->numerocuentabancaria = $modelItem->numerocuentabancaria;
        $this->banco_id = $modelItem->banco_id;
        $this->activa = $modelItem->activa;
    }
}
