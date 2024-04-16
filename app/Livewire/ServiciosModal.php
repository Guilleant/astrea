<?php

namespace App\Livewire;

use App\Livewire\Forms\ServicioForm;
use App\Models\Servicio;
use LivewireUI\Modal\ModalComponent;
use Mary\Traits\Toast;

class ServiciosModal extends ModalComponent
{
    use Toast;

    public $title = 'Servicios';
    public $subtitle = '';
    public $separator = true;

    public ServicioForm $form;
    public ?Servicio $servicio = null;

    public function mount(Servicio $servicio = null): void
    {
        if ($servicio && $servicio->exists) {
            $this->form->setServicio($servicio);
        }
    }

    public function render()
    {
        return view('livewire.servicios-modal');
    }

    /**
     * Supported: 'sm', 'md', 'lg', 'xl', '2xl', '3xl', '4xl', '5xl', '6xl', '7xl'
     */
    public static function modalMaxWidth(): string
    {
        return 'md';
    }

    public function save()
    {

        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->closeModalWithEvents(['resetComponent']);
    }
}
