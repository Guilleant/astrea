<?php

namespace App\Services;

use App\Models\CertificadoPdf;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use TCPDF;

class CertificadoPdfServices
{
    public function generarCertificado($data)
    {
        // Crear documento tamaño 8.5 x 13 pulgadas (612 x 936 puntos)
        $pdf = new TCPDF('P', 'pt', array(612, 936), true, 'UTF-8', false);

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        // Imagen de fondo (guarda la imagen en public/)
        // $background = public_path('images/fondo_certificado.jpg');
        // $pdf->Image($background, 0, 0, 612, 936, '', '', '', false, 300, '', false, false, 0);

        // Título
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 20, "CERTIFICADO USO DE SUELO N°{$data['numero']}", 0, 1, 'C');

        // Contenido dinámico desde la BD
        $pdf->SetFont('helvetica', '', 12);
        $html = "
        <p>Que el bien inmueble ubicado en la dirección <b>{$data['direccion']}</b>, donde funciona el establecimiento comercial
        <b>{$data['establecimiento']}</b>, según el Plan Básico de Ordenamiento Territorial...</p>
        ";
        $pdf->writeHTML($html, true, false, true, false, '');

        // Tabla inferior
        $pdf->SetY(-180);
        $html_table = "
        <table border='1' cellpadding='5'>
            <tr>
                <td><b>Nombre</b></td>
                <td>{$data['funcionario']}</td>
            </tr>
            <tr>
                <td><b>Cargo</b></td>
                <td>{$data['cargo']}</td>
            </tr>
            <tr>
                <td><b>Firma</b></td>
                <td>____________________</td>
            </tr>
        </table>
        ";

        $pdf->writeHTML($html_table, true, false, true, false, '');

        // Ruta de almacenamiento
        $path = storage_path("app/public/cusosuelos/certificado_{$data['numero']}.pdf");

        // Guardar en Storage
        $pdf->Output($path, 'F'); // 'F' = Save to file

        return $path; // devolver la ruta del archivo guardado
    }
}
