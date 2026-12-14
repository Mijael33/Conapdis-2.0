<?php

namespace App\Console\Commands;

use App\Models\Empresa;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class FindCompaniesFromExcel extends Command
{
    protected $signature = 'empresas:buscar-por-excel {--file= : Ruta del archivo Excel (por defecto storage/app/migration_empresas.xlsx)} {--sheet= : Nombre de la hoja (opcional)} {--csv= : Ruta para exportar CSV con resultados (opcional)}';

    protected $description = 'Lee un Excel con RIFs (columna C) y lista empresas registradas encontradas en CONAPDIS.';

    public function handle(): int
    {
        $defaultPath = storage_path('app/migration_empresas.xlsx');
        $filePath = $this->option('file') ?: $defaultPath;

        if (! file_exists($filePath)) {
            $this->error("No se encontró el archivo: {$filePath}");
            return Command::FAILURE;
        }

        try {
            $spreadsheet = IOFactory::load($filePath);
        } catch (\Throwable $e) {
            $this->error('Error abriendo el Excel: ' . $e->getMessage());
            return Command::FAILURE;
        }

        $sheetName = $this->option('sheet');
        $sheet = $sheetName ? $spreadsheet->getSheetByName($sheetName) : $spreadsheet->getActiveSheet();
        if (! $sheet) {
            $this->error('No se pudo cargar la hoja especificada.');
            return Command::FAILURE;
        }

        $highestRow = (int) $sheet->getHighestRow();
        $results = [];
        $foundCount = 0;

        // Encabezado del output
        $this->info("Procesando {$highestRow} filas (columna C como RIF)...");

        for ($row = 1; $row <= $highestRow; $row++) {
            $rifCell = trim((string) $sheet->getCellByColumnAndRow(3, $row)->getValue()); // Columna C = 3
            if ($row === 1 && preg_match('/rif/i', $rifCell)) {
                // Saltar encabezado si la primera fila contiene 'RIF'
                continue;
            }
            if ($rifCell === '') {
                continue;
            }

            $rifNorm = $this->normalizeRif($rifCell);

            // Buscar por RIF exacto o normalizado (quitando guiones), case-insensitive
            $query = Empresa::query()
                ->whereRaw('REPLACE(UPPER(rif), "-", "") = ?', [$rifNorm])
                ->orWhereRaw('UPPER(rif) = ?', [strtoupper($rifCell)]);

            $matches = $query->get(['id', 'nombre', 'rif']);

            if ($matches->isNotEmpty()) {
                $foundCount += $matches->count();
                foreach ($matches as $m) {
                    $results[] = [
                        'rif_busqueda' => $rifCell,
                        'rif_db' => $m->rif,
                        'empresa_id' => $m->id,
                        'empresa_nombre' => $m->nombre,
                    ];
                }
            }
        }

        if (empty($results)) {
            $this->warn('No se encontraron empresas con los RIF suministrados.');
        } else {
            // Mostrar tabla en consola (limitando para no saturar)
            $this->table(['RIF (archivo)', 'RIF (BD)', 'Empresa ID', 'Empresa Nombre'], array_slice(array_map(function ($r) {
                return [$r['rif_busqueda'], $r['rif_db'], $r['empresa_id'], $r['empresa_nombre']];
            }, $results), 0, 200));

            $this->info("Coincidencias totales: {$foundCount}");
        }

        // Exportar CSV: si no se especifica, usar ruta por defecto
        $csvPath = $this->option('csv') ?: storage_path('app/empresas_encontradas.csv');
        try {
            $this->exportCsv($csvPath, $results);
            $this->info("Resultados exportados en: {$csvPath}");
        } catch (\Throwable $e) {
            $this->error('Error exportando CSV: ' . $e->getMessage());
        }

        return Command::SUCCESS;
    }

    private function normalizeRif(string $rif): string
    {
        $rif = strtoupper($rif);
        $rif = str_replace([' ', '-', '.', ','], '', $rif);
        return $rif;
    }

    private function exportCsv(string $path, array $rows): void
    {
        $dir = dirname($path);
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $fh = fopen($path, 'w');
        if (! $fh) {
            throw new \RuntimeException('No se pudo crear el archivo CSV');
        }
        // encabezados
        fputcsv($fh, ['rif_archivo', 'rif_bd', 'empresa_id', 'empresa_nombre']);
        foreach ($rows as $r) {
            fputcsv($fh, [$r['rif_busqueda'], $r['rif_db'], $r['empresa_id'], $r['empresa_nombre']]);
        }
        fclose($fh);
    }
}
