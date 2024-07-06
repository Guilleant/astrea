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
    public $personalWidth = Globals::W_3XL;

    public GrupoForm $form;
    public ?Grupo $modelItem = null;
    public $tipos_grupo = [
        [
            'id' => 'Arrendatario',
            'name' => 'Arrendatario',
        ],
        [
            'id' => 'Propietario',
            'name' => 'Propietario'
        ],
        [
            'id' => 'Pautar',
            'name' => 'Pautar'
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
        $groups = $this->grupos();

        return view('livewire.modals.grupo-modal-component', compact('groups'));
    }

    public function grupos()
    {
        $data = GrupoServices::all();
        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione grupo'
            ])
            ->toArray();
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
