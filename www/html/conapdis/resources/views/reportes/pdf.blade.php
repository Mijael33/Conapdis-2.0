<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->name }}</title>
    <style>
        @page {
            margin: 1cm;
            size: A4 landscape;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header p {
            margin: 0;
            font-size: 11px;
            opacity: 0.9;
        }

        .info-section {
            margin-bottom: 15px;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }

        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .info-label {
            display: table-cell;
            font-weight: bold;
            width: 150px;
            vertical-align: top;
        }

        .info-value {
            display: table-cell;
            vertical-align: top;
        }

        .filters-section {
            margin-bottom: 15px;
        }

        .filters-title {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 8px;
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 3px;
        }

        .filter-item {
            display: inline-block;
            background: #e9ecef;
            padding: 4px 8px;
            margin: 2px;
            border-radius: 3px;
            font-size: 9px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9px;
        }

        .data-table th {
            background: #667eea;
            color: white;
            padding: 8px 4px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #ddd;
            font-size: 9px;
        }

        .data-table td {
            padding: 6px 4px;
            border: 1px solid #ddd;
            vertical-align: top;
            word-wrap: break-word;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .data-table tbody tr:hover {
            background-color: #e9ecef;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            background: #f8f9fa;
            border-top: 1px solid #ddd;
            padding: 5px 15px;
            font-size: 8px;
            display: table;
            width: 100%;
        }

        .footer-left {
            display: table-cell;
            vertical-align: middle;
            text-align: left;
        }

        .footer-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
        }

        .summary-stats {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
            text-align: center;
        }

        .stat-item {
            display: inline-block;
            margin: 0 15px;
            font-weight: bold;
        }

        .stat-value {
            color: #667eea;
            font-size: 14px;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #666;
            font-style: italic;
        }

        .page-break {
            page-break-before: always;
        }

        /* Ajustes específicos para columnas */
        .col-id { width: 60px; }
        .col-date { width: 80px; }
        .col-number { width: 80px; text-align: right; }
        .col-currency { width: 100px; text-align: right; }
        .col-text { min-width: 120px; }
        .col-email { width: 150px; }
        .col-phone { width: 100px; }

        /* Responsive adjustments para diferentes tamaños */
        @media print {
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ $report->name }}</h1>
        <p>{{ $report->description ?? 'Reporte dinámico generado desde la tabla: ' . $report->main_table }}</p>
    </div>

    <!-- Información del reporte -->
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Fecha de generación:</div>
            <div class="info-value">{{ now()->format('d/m/Y H:i:s') }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Módulo:</div>
            <div class="info-value">{{ $report->modulo->name ?? 'N/A' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Tabla principal:</div>
            <div class="info-value">{{ $report->main_table }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Total de registros:</div>
            <div class="info-value">{{ $data->count() }}</div>
        </div>
        @if($report->joins && count($report->joins) > 0)
        <div class="info-row">
            <div class="info-label">Tablas relacionadas:</div>
            <div class="info-value">
                @foreach($report->joins as $join)
                    {{ $join['tabla_relacionada'] }}{{ !$loop->last ? ', ' : '' }}
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Filtros aplicados -->
    @if(!empty($filters) && array_filter($filters))
    <div class="filters-section">
        <div class="filters-title">Filtros Aplicados</div>
        @foreach($filters as $field => $value)
            @if($value)
            <span class="filter-item">
                <strong>{{ $field }}:</strong> {{ is_array($value) ? implode(', ', $value) : $value }}
            </span>
            @endif
        @endforeach
    </div>
    @endif

    <!-- Estadísticas resumen -->
    <div class="summary-stats">
        <div class="stat-item">
            <div class="stat-value">{{ $data->count() }}</div>
            <div>Registros Totales</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ count($columns) }}</div>
            <div>Columnas</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ now()->format('d/m/Y') }}</div>
            <div>Fecha</div>
        </div>
    </div>

    <!-- Tabla de datos -->
    @if($data->count() > 0)
    <table class="data-table">
        <thead>
            <tr>
                @foreach($columns as $column)
                <th class="{{ getColumnClass($column['field']) }}">
                    {{ $column['title'] }}
                </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr>
                @foreach($columns as $column)
                <td class="{{ getColumnClass($column['field']) }}">
                    {{ formatValue($row[$column['field']] ?? '', $column['field']) }}
                </td>
                @endforeach
            </tr>
            
            {{-- Salto de página cada 25 registros --}}
            @if(($index + 1) % 25 === 0 && !$loop->last)
            </tbody>
        </table>
        <div class="page-break"></div>
        <table class="data-table">
            <thead>
                <tr>
                    @foreach($columns as $column)
                    <th class="{{ getColumnClass($column['field']) }}">
                        {{ $column['title'] }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
            @endif
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-data">
        <h3>No se encontraron datos</h3>
        <p>No hay registros que coincidan con los filtros aplicados.</p>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <div class="footer-left">
            {{ config('app.name', 'Sistema de Reportes') }} - Generado automáticamente
        </div>
        <div class="footer-right">
            Página {PAGE_NUM} de {PAGE_COUNT}
        </div>
    </div>

    @php
    // Helper functions para el formato
    function getColumnClass($field) {
        $field = strtolower($field);
        
        if (strpos($field, 'id') !== false && strlen($field) <= 5) {
            return 'col-id';
        }
        if (strpos($field, 'fecha') !== false || strpos($field, 'date') !== false || strpos($field, '_at') !== false) {
            return 'col-date';
        }
        if (strpos($field, 'monto') !== false || strpos($field, 'precio') !== false || strpos($field, 'total') !== false) {
            return 'col-currency';
        }
        if (strpos($field, 'cantidad') !== false || strpos($field, 'numero') !== false || strpos($field, 'edad') !== false) {
            return 'col-number';
        }
        if (strpos($field, 'email') !== false || strpos($field, 'correo') !== false) {
            return 'col-email';
        }
        if (strpos($field, 'telefono') !== false || strpos($field, 'phone') !== false) {
            return 'col-phone';
        }
        
        return 'col-text';
    }

    function formatValue($value, $field) {
        if ($value === null || $value === '') {
            return '-';
        }
        
        $field = strtolower($field);
        
        // Fechas
        if (strpos($field, 'fecha') !== false || strpos($field, 'date') !== false || strpos($field, '_at') !== false) {
            try {
                $date = new DateTime($value);
                return $date->format('d/m/Y');
            } catch (Exception $e) {
                return $value;
            }
        }
        
        // Monedas
        if (strpos($field, 'monto') !== false || strpos($field, 'precio') !== false || strpos($field, 'total') !== false) {
            if (is_numeric($value)) {
                return number_format($value, 2, ',', '.') . ' Bs';
            }
        }
        
        // Números
        if (strpos($field, 'cantidad') !== false || strpos($field, 'numero') !== false) {
            if (is_numeric($value)) {
                return number_format($value, 0, ',', '.');
            }
        }
        
        // Truncar textos muy largos
        if (strlen($value) > 50) {
            return substr($value, 0, 47) . '...';
        }
        
        return $value;
    }
    @endphp
</body>
</html> 