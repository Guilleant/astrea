<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\PredioForm;
use App\Livewire\PrediosComponent;
use App\Models\Predio;
use App\Services\DestinoServices;
use App\Services\PredioServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class PrediosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public PredioForm $form;
    //public ?Predio $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = PredioServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setPredio($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $destinos = DestinoServices::allselect()->toArray();
        $estratos = [
            ['id' => 1, 'name' => '1'],
            ['id' => 2, 'name' => '2'],
            ['id' => 3, 'name' => '3'],
            ['id' => 4, 'name' => '4'],
            ['id' => 5, 'name' => '5'],
            ['id' => 6, 'name' => '6'],
        ];
        return view('livewire.modals.predios-modal-component', compact('destinos', 'estratos'));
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
        $this->dispatch(['cancelModal'])->to(PrediosComponent::class);
    }
}
