<?php

namespace App\Livewire\Forms;

use App\Models\Valor;
use App\Services\ValorServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ValorForm extends Form
{
    #[Validate('required', as: 'Nombre del Valor',  message: 'El :attribute Es Obligatorio')]
    public $tipovalor_id;
public $valor;

    public $editId = null;
    public ?Valor $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipovalor_id' => $this->tipovalor_id,
'valor' => $this->valor,
        ];

        $resp = ValorServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setValor(?Valor $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipovalor_id = $modelItem->tipovalor_id;
$this->valor = $modelItem->valor;
    }
}
