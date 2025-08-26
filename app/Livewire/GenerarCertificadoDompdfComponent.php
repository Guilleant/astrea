<?php

namespace App\Livewire;

use App\Services\CertificadoDompdfServices;
use App\Services\RespuestasolicitudServices;
use Carbon\Carbon;
use DateTime;
use Exception;
use IntlDateFormatter;
use Livewire\Component;
use Mary\Traits\Toast;

class GenerarCertificadoDompdfComponent extends Component
{
    use Toast;

    // public $idsuelo;

    public function render()
    {
        return view('livewire.generar-certificado-dompdf-component');
    }

    public function generarPdfSuelo($idsuelo)
    {
        try {
            $respuesta = RespuestasolicitudServices::getBySueloId($idsuelo);
            if ($respuesta) {
                $data = [
                    'numero' => $respuesta->id,
                    'establecimiento' => $respuesta->suelo->establecimientoEvento->razonSocial_Evento,
                    'direccion' => $respuesta->suelo->establecimientoEvento->direccionEstablecimiento_Evento,
                    'area' => $respuesta->area->nombreArea,
                    'usoprincipal' => $respuesta->actividad->descripcionNorma,
                    'usocomplementario' => $respuesta->cuadro->permitidos,
                    'usorestringido' => $respuesta->cuadro->condicionados,
                    'usoprohibido' => $respuesta->cuadro->altoImpacto,
                    'nombresolicitante' => $respuesta->suelo->solicitante->nombreSolicitante,
                    'identificacionsolicitante' => $respuesta->suelo->solicitante->tipoidentificacion->abreviaturaTipoIdentificacion . ' ' . $respuesta->suelo->solicitante->nroIdentificacion,
                    'secretario' => $respuesta->firmasecretario->nombreFirma,
                    'firmasecretario' => $respuesta->firmasecretario->rutaFirma,
                    'elabora' => $respuesta->firmaelabora->nombreFirma,
                    'firmaelabora' => $respuesta->firmaelabora->rutaFirma,
                    'aprueba' => $respuesta->firmaaprueba->nombreFirma,
                    'firmaaprueba' => $respuesta->firmaaprueba->rutaFirma,
                    'fechafirma' => $this->formatoFecha($respuesta->updated_at)
                ];

                $service = new CertificadoDompdfServices();
                $relativePath = $service->generarCertificado($data);

                // URL pública para abrir en navegador
                $url = asset("storage/{$relativePath}");

                // si se llama desde Livewire
                $this->dispatch('open-pdf', url: $url);

                // Retornar el path completo en el servidor
                $path = storage_path("app/public/{$relativePath}");

                // En este punto ya tienes el archivo PDF en storage/app/public/
                // Luego aquí lo podrías adjuntar y enviar por correo
                // Ejemplo: Mail::to(...)->send(new CertificadoMail($path));

                $this->success("PDF generado en: $path", position: 'toast-bottom');
            } else {
                $this->warning("Aún no hay respuesta", position: 'toast-bottom');
            }
        } catch (Exception $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public function formatoFecha($fecha)
    {
        // Array con los números en letras (puedes extender si necesitas más de 31)
        $numerosEnLetras = [
            1 => 'uno',
            2 => 'dos',
            3 => 'tres',
            4 => 'cuatro',
            5 => 'cinco',
            6 => 'seis',
            7 => 'siete',
            8 => 'ocho',
            9 => 'nueve',
            10 => 'diez',
            11 => 'once',
            12 => 'doce',
            13 => 'trece',
            14 => 'catorce',
            15 => 'quince',
            16 => 'dieciséis',
            17 => 'diecisiete',
            18 => 'dieciocho',
            19 => 'diecinueve',
            20 => 'veinte',
            21 => 'veintiuno',
            22 => 'veintidós',
            23 => 'veintitrés',
            24 => 'veinticuatro',
            25 => 'veinticinco',
            26 => 'veintiséis',
            27 => 'veintisiete',
            28 => 'veintiocho',
            29 => 'veintinueve',
            30 => 'treinta',
            31 => 'treinta y uno'
        ];

        // Crear objeto Carbon
        $fecha_objeto = Carbon::parse($fecha)->locale('es');

        // Día en número
        $dia = $fecha_objeto->day;

        // Día en texto
        $diaTexto = $numerosEnLetras[$dia] ?? $dia;

        // Mes y año
        $mes = $fecha_objeto->translatedFormat('F'); // mes en español
        $anio = $fecha_objeto->year;

        // Construcción final
        return "{$diaTexto} ({$dia}) días del mes de {$mes} de {$anio}";
    }
}
