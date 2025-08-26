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
    #[Validate('required', as: 'Cargo',  message: 'El :attribute Es Obligatorio')]
    public $cargoFirma;
    public $firma;
    public $rutaFirma;
    public $tipoImagen;
    #[Validate('required', as: 'Usuario registrado',  message: 'El :attribute Es Obligatorio')]
    public $user_id;
    public $file;

    public $editId = null;
    public ?Firmaautorizada $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'user_id' => $this->user_id,
            'nombreFirma' => $this->nombreFirma,
            'cargoFirma' => $this->cargoFirma,
            'file' => $this->file,
        ];

        $resp = FirmaautorizadaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setFirmaautorizada(?Firmaautorizada $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->user_id = $modelItem->user_id;
        $this->nombreFirma = $modelItem->nombreFirma;
        $this->cargoFirma = $modelItem->cargoFirma;
        $this->firma = $modelItem->firma;
        $this->rutaFirma = $modelItem->rutaFirma;
        $this->tipoImagen = $modelItem->tipoImagen;
    }
}
