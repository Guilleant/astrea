<?php

namespace App\Livewire\Modals;

use App\Livewire\CuentapropietariosComponent;
use App\Livewire\Forms\CuentapropietarioForm;
use App\Models\User;
use App\Services\BancoServices;
use App\Services\CuentapropietarioServices;
use App\Services\PropietarioarrendatarioServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class CuentapropietariosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public $editing = false;
    public CuentapropietarioForm $form;

    public $propietarioArrendatariosOptions = [];
    public $bancosOptions = [];
    public $activaOptions = [
        [
            'id' => 'Si',
            'name' => 'Si'
        ],
        [
            'id' => 'No',
            'name' => 'No'
        ]
    ];

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->editing = $idEdit != null;
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = CuentapropietarioServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setCuentapropietario($modelItem);
            }
        }

        $propietarioArrendatarios = PropietarioarrendatarioServices::all();
        $this->propietarioArrendatariosOptions = $propietarioArrendatarios->filter(function ($propietario) {
            // Se obtiene el usuario para poder verificar su rol
            $user = User::find($propietario->id);
            return $user->roles[0]->name == 'Pautar';
        })->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->razonsocial
            ];
        });

        $bancos = BancoServices::all();
        $this->bancosOptions = $bancos->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->nombre
            ];
        });

        if (auth()->user()->roles[0]->name == 'Pautar') {
            $this->form->propietarioarrendatario_id = auth()->user()->id;
        }
    }

    public function render()
    {
        $editing = $this->editing;
        return view('livewire.modals.cuentapropietarios-modal-component', compact('editing'));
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
        $this->dispatch(['cancelModal'])->to(CuentapropietariosComponent::class);
    }
}
