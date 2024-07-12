<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habitacion;
use App\Services\ContratoServices;
use Barryvdh\DomPDF\Facade\Pdf;

class GeneradorDeContratoController extends Controller
{
   
public function ContratoHabitacion($idhabitacion){

    $habitacion = Habitacion::with('inmueble')->findOrFail($idhabitacion);
    $propietario = $habitacion->inmueble->propietarioArrendatario;
    $nombrePropietario = $propietario->razonsocial;
    $idPropietario = $propietario->nroidentificacion;

    $arrendatario = 1 ; //remplazar con Auth::user()->id;
    $contrato = ContratoServices::getById(2);
    $contrato = $contrato->cuerpocontrato;
    preg_match_all('/\[\[(.*?)\]\]/', $contrato, $matches);
    $variables = $matches[1];

    $replacements = [];

    foreach ($variables as $variable) {
        switch ($variable) {
            case 'Nombre del inmueble':
                $replacements[$variable] = $habitacion->descripcion;
                break;
            case 'Direccion del inmueble':
                $replacements[$variable] = $habitacion->inmueble->direccion;
                break;
            case 'Numero de matricula':
                $replacements[$variable] = $habitacion->inmueble->matriculainmobiliaria;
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
                $replacements[$variable] = $habitacion->precio;
                break;
            case 'Valor de administracion':
                $replacements[$variable] = $habitacion->administracion;
                break;
            default:
                $replacements[$variable] = '';
                break;
        }
    }

    foreach ($replacements as $key => $value) {
        $contrato = str_replace("[[" . $key . "]]", $value, $contrato);
    }
    $pdf = Pdf::loadView('livewire.componentes.public.contrato', ['data' => $contrato]);
    return $pdf->stream('contrato.pdf');

}


}
