<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use App\Models\Report;

class DynamicReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $data;
    protected $report;
    protected $columns;

    public function __construct($data, Report $report)
    {
        $this->data = collect($data);
        $this->report = $report;
        $this->columns = $this->getColumnConfig();
        // Fallback: si no hay configuración de columnas (p. ej., reportes SQL),
        // construirla a partir de las llaves del primer registro de datos
        if (empty($this->columns)) {
            $this->columns = $this->buildColumnsFromData();
        }
    }

    /**
     * Retorna la colección de datos para exportar
     */
    public function collection()
    {
        return $this->data->map(function ($row) {
            $exportRow = [];
            foreach ($this->columns as $column) {
                $field = $column['field'];
                // Ahora todos los datos son arrays después de las correcciones
                $value = $row[$field] ?? '';
                
                // Formatear el valor según el tipo
                $exportRow[] = $this->formatCellValue($value, $column);
            }
            return $exportRow;
        });
    }

    /**
     * Define los encabezados de las columnas
     */
    public function headings(): array
    {
        if (empty($this->columns)) {
            return [];
        }
        return array_map(function ($column) {
            return $column['title'];
        }, $this->columns);
    }

    /**
     * Aplica estilos al archivo Excel
     */
    public function styles(Worksheet $sheet)
    {
        // Si no hay columnas, evitar establecer rangos inválidos
        if (empty($this->columns)) {
            return [];
        }
        $headerRow = 1;
        $lastColumn = $this->getLastColumn();
        $lastRow = $this->data->count() + 1;

        // Estilo para encabezados
        $sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Estilo para datos (sin loop por fila para soportar datasets grandes)
        if ($lastRow > 1) {
            $sheet->getStyle("A2:{$lastColumn}{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
        }

        // Ajustar altura de filas
        $sheet->getDefaultRowDimension()->setRowHeight(20);
        $sheet->getRowDimension($headerRow)->setRowHeight(25);

        // Congelar primera fila
        $sheet->freezePane('A2');

        // Agregar título del reporte
        $sheet->insertNewRowBefore(1, 2);
        $sheet->mergeCells("A1:{$lastColumn}1");
        $sheet->setCellValue('A1', $this->report->name);
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '1F4E79'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Agregar información adicional
        $sheet->setCellValue("A2", "Generado el: " . now()->format('d/m/Y H:i:s'));
        $sheet->setCellValue("B2", "Total de registros: " . $this->data->count());
        $sheet->getStyle('A2:B2')->applyFromArray([
            'font' => ['size' => 10, 'italic' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E7E6E6'],
            ],
        ]);

        return [];
    }

    /**
     * Define el ancho de las columnas
     */
    public function columnWidths(): array
    {
        $widths = [];
        if (empty($this->columns)) {
            return $widths;
        }
        $columnLetter = 'A';
        
        foreach ($this->columns as $column) {
            $width = $this->calculateColumnWidth($column);
            $widths[$columnLetter] = $width;
            $columnLetter++;
        }

        return $widths;
    }

    /**
     * Obtiene la configuración de columnas del reporte
     */
    private function getColumnConfig()
    {
        $columns = [];
        
        if (!empty($this->report->selected_columns)) {
            foreach ($this->report->selected_columns as $column) {
                $columnName = $column['column'] ?? $column;
                $customAlias = $column['alias_sql'] ?? null;
                
                // Usar la misma lógica que ReportService para generar el field
                $field = $this->generateColumnAlias($columnName, $customAlias);
                
                $columns[] = [
                    'field' => $field,
                    'title' => $column['alias'] ?? $columnName,
                    'type' => $this->detectColumnType($columnName),
                ];
            }
        }

        return $columns;
    }

    /**
     * Construye la definición de columnas a partir de los datos cuando no hay configuración.
     */
    private function buildColumnsFromData(): array
    {
        $first = $this->data->first();
        if (empty($first) || !is_array($first)) {
            return [];
        }
        $columns = [];
        foreach (array_keys($first) as $field) {
            $columns[] = [
                'field' => $field,
                'title' => $field,
                'type' => $this->detectColumnType($field),
            ];
        }
        return $columns;
    }

    /**
     * Genera un alias consistente para las columnas (igual que ReportService)
     */
    private function generateColumnAlias(string $columnName, ?string $customAlias)
    {
        // Si hay un alias personalizado, usarlo
        if ($customAlias && !empty($customAlias)) {
            return $customAlias;
        }
        
        // Si la columna tiene prefijo de tabla, extraer solo el nombre
        if (strpos($columnName, '.') !== false) {
            $parts = explode('.', $columnName);
            return end($parts);
        }
        
        // Retornar el nombre tal como está
        return $columnName;
    }

    /**
     * Detecta el tipo de columna para formateo
     */
    private function detectColumnType($columnName)
    {
        $columnName = strtolower($columnName);
        
        if (strpos($columnName, 'fecha') !== false || 
            strpos($columnName, 'date') !== false || 
            strpos($columnName, '_at') !== false) {
            return 'date';
        }
        
        if (strpos($columnName, 'monto') !== false || 
            strpos($columnName, 'precio') !== false || 
            strpos($columnName, 'valor') !== false || 
            strpos($columnName, 'total') !== false) {
            return 'currency';
        }
        
        if (strpos($columnName, 'cantidad') !== false || 
            strpos($columnName, 'numero') !== false || 
            strpos($columnName, 'edad') !== false ||
            strpos($columnName, 'id') !== false) {
            return 'number';
        }
        
        return 'text';
    }

    /**
     * Formatea el valor de la celda según su tipo
     */
    private function formatCellValue($value, $column)
    {
        if ($value === null || $value === '') {
            return '';
        }

        switch ($column['type']) {
            case 'date':
                try {
                    $date = new \DateTime($value);
                    return $date->format('d/m/Y');
                } catch (\Exception $e) {
                    return $value;
                }
                
            case 'currency':
                if (is_numeric($value)) {
                    return number_format($value, 2, ',', '.');
                }
                return $value;
                
            case 'number':
                if (is_numeric($value)) {
                    return number_format($value, 0, ',', '.');
                }
                return $value;
                
            default:
                return $value;
        }
    }

    /**
     * Calcula el ancho apropiado para cada columna
     */
    private function calculateColumnWidth($column)
    {
        $baseWidth = 15;
        $titleLength = strlen($column['title']);
        
        switch ($column['type']) {
            case 'date':
                return max($baseWidth, $titleLength + 2);
                
            case 'currency':
            case 'number':
                return max($baseWidth, $titleLength + 3);
                
            default:
                return max($baseWidth + 5, $titleLength + 10);
        }
    }

    /**
     * Obtiene la última columna en formato Excel (A, B, C... Z, AA, AB...)
     */
    private function getLastColumn()
    {
        $columnCount = count($this->columns);
        if ($columnCount <= 0) {
            return 'A';
        }
        $lastColumn = '';
        
        while ($columnCount > 0) {
            $columnCount--;
            $lastColumn = chr(65 + ($columnCount % 26)) . $lastColumn;
            $columnCount = intval($columnCount / 26);
        }
        
        return $lastColumn;
    }
} 