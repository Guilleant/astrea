<?php

namespace App\Livewire\Forms;

use App\Models\Cuadrouso;
use App\Services\CuadrousoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CuadrousoForm extends Form
{
    #[Validate('required', as: 'Nombre del Cuadrouso',  message: 'El :attribute Es Obligatorio')]
    public $vigencia_id;
    public $ficha_id;
    public $tratamiento_id;
    public $area_id;
    public $permitidos;
    public $condicionados;
    public $altoImpacto;

    public $editId = null;
    public ?Cuadrouso $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'vigencia_id' => $this->vigencia_id,
            'ficha_id' => $this->ficha_id,
            'tratamiento_id' => $this->tratamiento_id,
            'area_id' => $this->area_id,
            'permitidos' => $this->permitidos,
            'condicionados' => $this->condicionados,
            'altoImpacto' => $this->altoImpacto,
        ];

        $resp = CuadrousoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setCuadrouso(?Cuadrouso $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->vigencia_id = $modelItem->vigencia_id;
        $this->ficha_id = $modelItem->ficha_id;
        $this->tratamiento_id = $modelItem->tratamiento_id;
        $this->area_id = $modelItem->area_id;
        $this->permitidos = $modelItem->permitidos;
        $this->condicionados = $modelItem->condicionados;
        $this->altoImpacto = $modelItem->altoImpacto;
    }
}
