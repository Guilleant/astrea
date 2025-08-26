<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelLow;
use Endroid\QrCode\Label\Alignment\LabelAlignmentCenter;
use Endroid\QrCode\Label\Font\NotoSans;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;
use TCPDF2DBarcode;

class CertificadoDompdfServices
{
    public function generarCertificado($data)
    {
        $this->generarQrConTcpdf($data['numero']);

        // Renderizar la vista con datos
        $pdf = Pdf::loadView('pdf.cuscorozalsucre', compact('data'));

        // Definir tamaño de página en pulgadas (8.5 x 13)
        $pdf->setPaper([0, 0, 612, 936], 'portrait');

        // --- OPCIONES ---
        // 1) Mostrar en navegador
        // return $pdf->stream("certificado.pdf");

        // 2) Descargar directamente
        // return $pdf->download("certificado.pdf");

        // 3) Guardar en el servidor (para adjuntar luego en email)
        // Contenido binario del PDF
        $pdfContent = $pdf->output();

        // Ruta relativa dentro de storage/app/public/
        $relativePath = "cusosuelos/certificado_{$data['numero']}.pdf";

        // Guardar en disco "public"
        Storage::disk('public')->put($relativePath, $pdfContent);

        return $relativePath;
    }

    public function generarQrConTcpdf(string $numero): string
    {
        $urlVerificacion = url("/verificar-certificado/{$numero}");

        // Crear QR
        $barcode = new TCPDF2DBarcode($urlVerificacion, 'QRCODE,H');

        // Generar PNG (string en base64)
        $pngData = $barcode->getBarcodePngData(6, 6, [0, 0, 0]);

        // Guardar en storage/app/public/qrcodes/
        $path = "qrcodes/qr_{$numero}.png";
        Storage::disk('public')->put($path, $pngData);

        // Retornar ruta absoluta
        return storage_path("app/public/{$path}");
    }
}
