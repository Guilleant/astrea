<?php

namespace App\Livewire\Forms;

use App\Models\Firmaautorizada;
use App\Services\FirmaautorizadaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class FirmaautorizadaForm extends Form
{
    #[Validate('required', as: 'Nombre del Firmaautorizada',  message: 'El :attribute Es Obligatorio')]
    public $nombreFirma;
    public $cargoFirma;
    public $firma;
    public $rutaFirma;
    public $tipoImagen;
    public $file;

    public $editId = null;
    public ?Firmaautorizada $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombreFirma' => $this->nombreFirma,
            'cargoFirma' => $this->cargoFirma,
            'file' => $this->file,
            'firma' => '',
            'rutaFirma' => '',
            'tipoImagen' => '',
        ];

        $resp = FirmaautorizadaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setFirmaautorizada(?Firmaautorizada $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombreFirma = $modelItem->nombreFirma;
        $this->cargoFirma = $modelItem->cargoFirma;
        $this->firma = $modelItem->firma;
        $this->rutaFirma = $modelItem->rutaFirma;
        $this->tipoImagen = $modelItem->tipoImagen;
    }
}
