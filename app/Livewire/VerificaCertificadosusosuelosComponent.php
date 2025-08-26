<?php

namespace App\Livewire;

use App\Services\RespuestasolicitudServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class VerificaCertificadosusosuelosComponent extends Component
{
    use Toast;

    public $idcert;
    public $fecha;

    public function mount() {}

    #[Layout('components.layouts.publica')]
    public function render()
    {
        $respuesta = RespuestasolicitudServices::getById($this->idcert);
        if ($respuesta) {
            $this->fecha = optional($respuesta->updated_at)->format('Y-m-d');
        }

        return view('livewire.verifica-certificadosusosuelos-component', compact('respuesta'));
    }
}
