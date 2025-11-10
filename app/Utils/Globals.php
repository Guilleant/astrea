<?php

namespace App\Utils;

use App\Jobs\SendEmailJob;
use App\Mail\ContactUsMail;
use App\Mail\UsoSueloMail;
use App\Models\User;
use App\Notifications\CertUsoMailNotification;
use App\Services\CertificadoDompdfServices;
use App\Services\DependenciasServices;
use App\Services\RespuestasolicitudServices;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Globals
{
    const W_SM = 'sm';
    const W_MD = 'md';
    const W_LG = 'lg';
    const W_XL = 'xl';
    const W_2XL = '2xl';
    const W_3XL = '3xl';
    const W_4XL = '4xl';
    const W_5XL = '5xl';
    const W_6XL = '6xl';
    const W_7XL = '7xl';
    const W_SC2XL = 'screen-2xl';

    public static function generarPdfSuelo($idsuelo)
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
                    'cargosecretario' => $respuesta->firmasecretario->cargoFirma,
                    'firmasecretario' => $respuesta->firmasecretario->rutaFirma,
                    'elabora' => $respuesta->firmaelabora->nombreFirma,
                    'cargoelabora' => $respuesta->firmaelabora->cargoFirma,
                    'firmaelabora' => $respuesta->firmaelabora->rutaFirma,
                    'aprueba' => $respuesta->firmaaprueba->nombreFirma,
                    'cargoaprueba' => $respuesta->firmaaprueba->cargoFirma,
                    'firmaaprueba' => $respuesta->firmaaprueba->rutaFirma,
                    'fechafirma' => self::formatoFecha($respuesta->updated_at),
                    'fechafinal' => $respuesta->updated_at->format('d-m-Y')
                ];

                $service = new CertificadoDompdfServices();
                $relativePath = $service->generarCertificado($data);

                return response()->json(['message' => 'OK', 'relativePath' => $relativePath], 200);
            } else {
                return response()->json(['message' => 'OK'], 500);
            }
        } catch (Exception $th) {
            return response()->json(['message' => 'OK'], 500);
        }
    }

    public static function formatoFecha($fecha, $tipo = 1)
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

    public static function redireccionProcesoNotificacion($data)
    {
        $mensajes = null;

        try {
            $notification = new \MBarlow\Megaphone\Types\Important(
                $data['title'], // Notification Title
                $data['body'], // Notification Body
                $data['url'], // Optional: URL. Megaphone will add a link to this URL within the Notification display.
                // 'Más...' // Optional: Link Text. The text that will be shown on the link button.
            );

            $dep = DependenciasServices::getById($data['dependencia_id']);
            $user = $dep?->user;
            $user?->notify($notification);

            $mensajes = "Notificaciones enviadas.";

            // $user?->notify(new CertUsoMailNotification($data));
            $data['to'] = $user?->email;
            self::sendMailExterno($data);

            $mensajes .= "<br>Correos enviados.";

            return response()->json(['message' => $mensajes], 200);
        } catch (\Throwable $e) {
            Log::error("Error en SendEmailJob: " . $e->getMessage());
            if (!$mensajes) {
                $mensajes .= "{$e->getMessage()}.";
                return response()->json(['message' => $mensajes], 500);
            }

            $mensajes .= "<br>{$e->getMessage()}.";
            return response()->json(['message' => $mensajes], 200);
        }
    }

    public static function sendMailExterno($data)
    {
        $mensajes = null;

        try {
            Mail::to($data['to'])->queue(new UsoSueloMail(
                $data['title'],
                $data['body'],
                $data['url']
            ));

            return response()->json(['message' => "Correo a solicitante enviado."], 200);
        } catch (\Throwable $e) {
            Log::error("Error en SendEmailJob: " . $e->getMessage());
            if (!$mensajes) {
                $mensajes .= "{$e->getMessage()}.";
                return response()->json(['message' => $mensajes], 500);
            }

            $mensajes .= "<br>{$e->getMessage()}.";
            return response()->json(['message' => $mensajes], 200);
        }
    }
}
