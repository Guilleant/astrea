<?php

namespace App\Livewire;

use App\Services\CertificadoPdfServices;
use Livewire\Component;
use Mary\Traits\Toast;

class GenerarCertificadoComponent extends Component
{
    public $certificadoId;

    public function render()
    {
        return view('livewire.generar-certificado-component');
    }

    public function generarPdf()
    {
        // Aquí obtienes datos de la BD
        $data = [
            'numero' => '0175',
            'direccion' => 'C 40 21G 41',
            'establecimiento' => 'LAFANIA SALSA Y BERVENA GASTRO BAR',
            'funcionario' => 'Carmen Ana Mercado Pérez',
            'cargo' => 'Secretaria de Planeación Municipal',
        ];

        $service = new CertificadoPdfServices();
        $path = $service->generarCertificado($data);

        dd('message', "PDF generado y almacenado en: $path");
    }
}
