<?php

namespace App\Livewire\Forms;

use App\Models\Predio;
use App\Services\PredioServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PredioForm extends Form
{
    #[Validate('required', as: 'Nombre del Predio',  message: 'El :attribute Es Obligatorio')]
    public $ref_larga;
    public $ref_corta;
    public $matricula;
    public $direccion;
    public $destino_id;
    public $estrato;

    public $editId = null;
    public ?Predio $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'ref_larga' => $this->ref_larga,
            'ref_corta' => $this->ref_corta,
            'matricula' => $this->matricula,
            'direccion' => $this->direccion,
            'destino_id' => $this->destino_id,
            'estrato' => $this->estrato,
        ];

        $resp = PredioServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setPredio(?Predio $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->ref_larga = $modelItem->ref_larga;
        $this->ref_corta = $modelItem->ref_corta;
        $this->matricula = $modelItem->matricula;
        $this->direccion = $modelItem->direccion;
        $this->destino_id = $modelItem->destino_id;
        $this->estrato = $modelItem->estrato;
    }
}
