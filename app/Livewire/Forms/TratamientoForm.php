<?php

namespace App\Livewire\Forms;

use App\Models\Tratamiento;
use App\Services\TratamientoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TratamientoForm extends Form
{
    #[Validate('required', as: 'Nombre del Tratamiento',  message: 'El :attribute Es Obligatorio')]
    public $nombreTto;
    public $colorTto;

    public $editId = null;
    public ?Tratamiento $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombreTto' => $this->nombreTto,
            'colorTto' => strtoupper(ltrim($this->colorTto, '#')),
        ];

        $resp = TratamientoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTratamiento(?Tratamiento $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombreTto = $modelItem->nombreTto;
        $this->colorTto = str_starts_with($modelItem->colorTto, '#')
            ? $modelItem->colorTto
            : '#' . $modelItem->colorTto;
    }
}
