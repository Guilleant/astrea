<?php

namespace App\Livewire\Forms;

use App\Models\Area;
use App\Services\AreaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class AreaForm extends Form
{
    #[Validate('required', as: 'Nombre del Area',  message: 'El :attribute Es Obligatorio')]
    public $nombreArea;
    public $colorArea;

    public $editId = null;
    public ?Area $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombreArea' => $this->nombreArea,
            'colorArea' => $this->colorArea,
        ];

        $resp = AreaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setArea(?Area $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombreArea = $modelItem->nombreArea;
        $this->colorArea = str_starts_with($modelItem->colorArea, '#')
            ? $modelItem->colorArea
            : '#' . $modelItem->colorArea;
    }
}
