<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmpresaExportController extends Controller
{
    public function exportFromExcel(Request $request): StreamedResponse
    {
        $filePath = $request->query('file', storage_path('app/migration_empresas.xlsx'));
        $sheetName = $request->query('sheet');

        if (! file_exists($filePath)) {
            return response()->streamDownload(function () {
                echo "error,archivo_no_encontrado\n";
            }, 'empresas_encontradas_error.csv', [
                'Content-Type' => 'text/csv',
            ]);
        }

        try {
            $spreadsheet = IOFactory::load($filePath);
        } catch (\Throwable $e) {
            return response()->streamDownload(function () use ($e) {
                echo "error,excel_invalido," . str_replace(["\n", "\r", ","], ' ', $e->getMessage()) . "\n";
            }, 'empresas_encontradas_error.csv', [
                'Content-Type' => 'text/csv',
            ]);
        }

        $sheet = $sheetName ? $spreadsheet->getSheetByName($sheetName) : $spreadsheet->getActiveSheet();
        if (! $sheet) {
            return response()->streamDownload(function () {
                echo "error,hoja_no_encontrada\n";
            }, 'empresas_encontradas_error.csv', [
                'Content-Type' => 'text/csv',
            ]);
        }

        $highestRow = (int) $sheet->getHighestRow();

        return response()->streamDownload(function () use ($sheet, $highestRow) {
            $out = fopen('php://output', 'w');
            // encabezados
            fputcsv($out, ['rif_archivo', 'rif_bd', 'empresa_id', 'empresa_nombre']);

            for ($row = 1; $row <= $highestRow; $row++) {
                $rifCell = trim((string) $sheet->getCellByColumnAndRow(3, $row)->getValue()); // Columna C
                if ($row === 1 && preg_match('/rif/i', $rifCell)) {
                    continue; // saltar encabezado
                }
                if ($rifCell === '') {
                    continue;
                }
                $rifNorm = strtoupper(str_replace([' ', '-', '.', ','], '', $rifCell));

                $matches = Empresa::query()
                    ->whereRaw('REPLACE(UPPER(rif), "-", "") = ?', [$rifNorm])
                    ->orWhereRaw('UPPER(rif) = ?', [strtoupper($rifCell)])
                    ->get(['id', 'nombre', 'rif']);

                foreach ($matches as $m) {
                    fputcsv($out, [$rifCell, $m->rif, $m->id, $m->nombre]);
                }
            }

            fclose($out);
        }, 'empresas_encontradas.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
