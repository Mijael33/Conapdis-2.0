<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Log;

class CertificadoPdfService
{
    public function generatePdf($data)
    {
        try {
            // Convertir el objeto stdClass a array si es necesario
            $dataArray = is_object($data) ? (array)$data : $data;

            // Log para depuración
            Log::info('Datos recibidos en generatePdf:', $dataArray);

            // Validar que los datos necesarios existan
            if (!isset($dataArray['numero_certificado']) || !isset($dataArray['fecha_vencimiento'])) {
                throw new \Exception('Datos incompletos para generar el PDF');
            }

            // Generar el código QR
            $codigoQr = hash('MD5', $dataArray['numero_certificado'] . $dataArray['fecha_vencimiento']);
            $qrUrl = config('app.url') . '/qr/' . $codigoQr;

            // Generar el QR
            $qrCode = QrCode::format('png')
                ->size(50)
                ->margin(0)
                ->errorCorrection('H')
                ->generate($qrUrl);

            // Obtener la foto del PCD
            $fotoBase64 = '';
            if (isset($dataArray['url_foto']) && !empty($dataArray['url_foto'])) {
                $fotoPath = public_path('storage/uploads/' . $dataArray['url_foto']);
                if (file_exists($fotoPath)) {
                    $fotoBase64 = base64_encode(file_get_contents($fotoPath));
                } else {
                    Log::warning('No se encontró la foto en la ruta: ' . $fotoPath);
                }
            }

            // Preparar datos para el PDF
            $pdfData = [
                'certificado' => $dataArray,
                'qr_code' => base64_encode($qrCode),
                'foto_base64' => $fotoBase64
            ];

            // Generar el PDF
            $pdf = PDF::loadView('certificado.pdf', $pdfData)
                ->setPaper('letter')
                ->setOption('isHtml5ParserEnabled', true)
                ->setOption('isPhpEnabled', true);

            return $pdf;
        } catch (\Exception $e) {
            Log::error('Error al generar PDF: ' . $e->getMessage());
            throw $e;
        }
    }
} 