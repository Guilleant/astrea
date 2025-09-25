<?php

namespace App\Livewire\Modals;

use App\Livewire\FirmaautorizadasComponent;
use App\Livewire\Forms\FirmaautorizadaForm;
use App\Models\Firmaautorizada;
use App\Services\FirmaautorizadaServices;
use App\Services\UserServices;
use App\Utils\Globals;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Mary\Traits\Toast;


class FirmaautorizadasModalComponent extends Component
{
    use Toast, WithFileUploads;

    public $openmodalcreate = false;
    public $idEdit = null;
    public $personalWidth = Globals::W_XL;

    public FirmaautorizadaForm $form;
    //public ?Firmaautorizada $modelItem = null;

    public $idGalería;
    public $idFileInput;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = FirmaautorizadaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setFirmaautorizada($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $this->idGalería = uniqid();
        $this->idFileInput = uniqid();
        $users = UserServices::allselect()->toArray();
        return view('livewire.modals.firmaautorizadas-modal-component', compact('users'));
    }

    public function save()
    {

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
        $this->dispatch(['cancelModal'])->to(FirmaautorizadasComponent::class);
    }

    public function removeFile($id = null)
    {
        if ($id) {
            unset($this->form->file[$id]);
        } else {
            unset($this->form->file);
            $this->form->file = null;
        }
    }
}
