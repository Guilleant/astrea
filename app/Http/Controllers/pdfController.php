<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contrato;
use App\Models\ContratoInmueble;
use App\Models\Inmueble;
use Barryvdh\DomPDF\Facade\Pdf;
class pdfController extends Controller
{
    public $documentoContrato;
   
    public function contrato($id)
    {
        $this->documentoContrato = ContratoInmueble::where('inmueble_id', $id)->get();
        $cuerpoContrato = Contrato::find($this->documentoContrato[0]->contrato_id)->cuerpocontrato;
        $inmueble = Inmueble::with('propietarioArrendatario')->findOrFail($id);
        $propietario = $inmueble->propietarioArrendatario;

        preg_match_all('/\[\[(.*?)\]\]/', $cuerpoContrato, $matches);
        $variables = $matches[1];

        $replacements = [];

        foreach ($variables as $variable) {
            switch ($variable) {
                case 'Nombre del inmueble':
                    $replacements[$variable] = $inmueble->descripcion;
                    break;
                case 'Direccion del inmueble':
                    $replacements[$variable] = $inmueble->direccion;
                    break;
                case 'Numero de matricula':
                    $replacements[$variable] = $inmueble->matricula;
                    break;
                case 'Arrendador':
                    $replacements[$variable] = 'juan perez';
                    break;
                case 'Documento arrendador':
                    $replacements[$variable] = '123456789';
                    break;
                case 'Arrendatario':
                    $replacements[$variable] = $propietario->razonsocial;
                    break;
                case 'Documento arrendatario':
                    $replacements[$variable] = $propietario->nroidentificacion;
                    break;
                case 'Duracion':
                    $replacements[$variable] = '12 meses';
                    break;
                case 'Fecha de inicio':
                    $replacements[$variable] = '12/12/2021';
                    break;
                case 'Fecha de vencimiento':
                    $replacements[$variable] = '12/12/2022';
                    break;
                case 'Valor del contrato':
                    $replacements[$variable] = $inmueble->canon;
                    break;
                case 'Valor de administracion':
                    $replacements[$variable] = $inmueble->administracion;
                    break;
                default:
                    $replacements[$variable] = '';
                    break;
            }
        }

        foreach ($replacements as $key => $value) {
            $cuerpoContrato = str_replace("[[" . $key . "]]", $value, $cuerpoContrato);
        }

        $pdf = Pdf::loadView('livewire.componentes.public.contrato', ['data' => $cuerpoContrato]);
        return $pdf->stream('contrato.pdf');
      #  return $cuerpoContrato;
    }
}
