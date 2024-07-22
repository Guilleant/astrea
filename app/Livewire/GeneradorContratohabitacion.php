<?php

namespace App\Livewire;

use App\Models\Caracteristica;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\User;
use App\Services\ContratoServices;
use App\Services\HabitacionesServices;
use App\Services\HashServices;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;


class GeneradorContratohabitacion extends Component
{
   
   

    public function ContratoHabitacion($idhabitacion)
    {

        $idhabitacion = HashServices::decodeId($idhabitacion);


        $habitacion = HabitacionesServices::getById($idhabitacion);
        #PROPIETARIO O ARRENDATARIO ES LA PERSONA QUE PONE EL BIEN EN ALQUILER PARA OBTENER BENEFICIOS ECONÓMICOS DEL MISMO
        $propietario = $habitacion->inmueble->propietarioArrendatario;

        # ARRENDADOR ES LA PERSONA QUE VA A ARRENDAR LA HABITACIÓN PARA SU USO
        $arrendador_id =  Auth::user()->id;
        $arrendador = User::find($arrendador_id);


     
        $contrato = ContratoServices::getById(1);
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
                    $replacements[$variable] = $arrendador->name;
                    break;
                case 'Documento arrendador':
                    $replacements[$variable] = '123456789'; #Aún no está definido en ninguna tabla
                    break;
                case 'Arrendatario':
                    $replacements[$variable] = $propietario->razonsocial;
                    break;
                case 'Documento arrendatario':
                    $replacements[$variable] = $propietario->nroidentificacion;
                    break;
                case 'Duracion':
                    $replacements[$variable] = '12 meses'; #Datos aún por solicitar
                    break;
                case 'Fecha de inicio':
                    $replacements[$variable] = '12/12/2021'; #Datos aún por solicitar
                    break;
                case 'Fecha de vencimiento':
                    $replacements[$variable] = '12/12/2022'; #Datos aún por solicitar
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
        #  $pdf = $pdf->output();
        #   return $pdf->stream('contrato.pdf');
        return response($pdf->output(), 200)->header('Content-Type', 'application/pdf');
    }

     #[Layout('components.layouts.publica')]
    public function vistaContrato($id)
    {
        $id_decode = HashServices::decodeId($id);
        $caracteristicas = Caracteristica::all();
        $habitacion = HabitacionesServices::getById($id_decode);
        return view('livewire.componentes.publica.generador-contratohabitacion', compact('id', 'habitacion', 'caracteristicas'));
    }
}
