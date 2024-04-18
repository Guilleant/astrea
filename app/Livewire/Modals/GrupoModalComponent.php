<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\GrupoForm;
use App\Models\Grupo;
use App\Services\GrupoServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class GrupoModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_MD;

    public GrupoForm $form;
    public ?Grupo $modelItem = null;
    public $tipos_grupo = [
        [
            'id' => 1,
            'name' => 'Arrendatario',
        ],
        [
            'id' => 2,
            'name' => 'Propietario'
        ],
    ];

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = GrupoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setGrupo($modelItem);
            }
        }
    }

    public function render()
    {
        $data = $this->grupos();
        $this->form->setGroupId($data[0]->id ?? null);

        $groups = array_map(function ($item) {
            return [
                'id' => $item['id'],
                'name' => $item['nombre']
            ];
        }, $data->toArray());
        return view('livewire.modals.grupo-modal-component', compact('groups'));
    }

    public function grupos()
    {
        return GrupoServices::all();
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
    }
}
