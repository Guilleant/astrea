<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\RegionDepartamentoMunicipioForm;
use App\Livewire\RegionDepartamentoMunicipiosComponent;
use App\Services\RegionDepartamentoMunicipioServices;
use App\Utils\Globals;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Mary\Traits\Toast;


class RegionDepartamentoMunicipiosModalComponent extends Component
{
    use Toast;
    use WithFileUploads;

    public $editImage = false;
    public $previousImage;
    public $openmodalcreate = false;
    public $personalWidth = Globals::W_3XL;

    public RegionDepartamentoMunicipioForm $form;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = RegionDepartamentoMunicipioServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setRegionDepartamentoMunicipio($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.region-departamento-municipios-modal-component');
    }

    public function save()
    {
        if ($this->editImage) {
            $nombreMunicipio = strtolower($this->form->nombre_municipio) . '.';
            $nombreImagen = $nombreMunicipio . $this->form->imagen->extension();
            $this->form->imagen = $this->form->imagen->storeAs('img/ciudad', $nombreImagen, 'public');
        }

        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->dispatch(['resetComponent']);
        $this->reset(['openmodalcreate']);
    }

    public function cancel()
    {
        $this->reset(['openmodalcreate']);
        $this->dispatch(['cancelModal'])->to(RegionDepartamentoMunicipiosComponent::class);
    }

    public function updateImage()
    {
        // Al cancelar la edición de la imagen, se vuelve a la imagen anterior
        $this->editImage == true
            ? $this->form->imagen = $this->previousImage
            : $this->previousImage = $this->form->imagen;

        $this->editImage = !$this->editImage;
    }
}
