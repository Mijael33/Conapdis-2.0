<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Report;

class ReportService
{
    /**
     * Obtener metadatos de columnas de una tabla
     */
    public function getColumnMetadata($tableName)
    {
        try {
            $columns = Schema::getColumnListing($tableName);
            $metadata = [];
            
            foreach ($columns as $column) {
                $metadata[$column] = [
                    'name' => $column,
                    'type' => $this->getColumnType($tableName, $column),
                    'nullable' => $this->isColumnNullable($tableName, $column),
                    'default' => $this->getColumnDefault($tableName, $column),
                    'has_distinct_values' => $this->hasDistinctValues($tableName, $column),
                    'min_value' => $this->getMinValue($tableName, $column),
                    'max_value' => $this->getMaxValue($tableName, $column),
                    'sample_values' => $this->getSampleValues($tableName, $column)
                ];
            }
            
            return $metadata;
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Obtener el tipo de dato de una columna
     */
    private function getColumnType($tableName, $columnName)
    {
        try {
            $doctrineSchemaManager = DB::connection()->getDoctrineSchemaManager();
            $columns = $doctrineSchemaManager->listTableColumns($tableName);
            
            if (isset($columns[$columnName])) {
                $type = $columns[$columnName]->getType()->getName();
                return $this->mapDoctrineTypeToFilterType($type);
            }
            
            return 'text';
        } catch (\Exception $e) {
            return 'text';
        }
    }

    /**
     * Mapear tipos de Doctrine a tipos de filtro
     */
    private function mapDoctrineTypeToFilterType($doctrineType)
    {
        $typeMap = [
            'string' => 'text',
            'text' => 'text',
            'integer' => 'number',
            'bigint' => 'number',
            'smallint' => 'number',
            'decimal' => 'number',
            'float' => 'number',
            'double' => 'number',
            'datetime' => 'date',
            'date' => 'date',
            'time' => 'date',
            'timestamp' => 'date',
            'boolean' => 'boolean',
            'json' => 'json',
            'array' => 'json'
        ];
        
        return $typeMap[$doctrineType] ?? 'text';
    }

    /**
     * Verificar si una columna es nullable
     */
    private function isColumnNullable($tableName, $columnName)
    {
        try {
            $doctrineSchemaManager = DB::connection()->getDoctrineSchemaManager();
            $columns = $doctrineSchemaManager->listTableColumns($tableName);
            
            if (isset($columns[$columnName])) {
                return $columns[$columnName]->getNotnull() === false;
            }
            
            return true;
        } catch (\Exception $e) {
            return true;
        }
    }

    /**
     * Obtener valor por defecto de una columna
     */
    private function getColumnDefault($tableName, $columnName)
    {
        try {
            $doctrineSchemaManager = DB::connection()->getDoctrineSchemaManager();
            $columns = $doctrineSchemaManager->listTableColumns($tableName);
            
            if (isset($columns[$columnName])) {
                return $columns[$columnName]->getDefault();
            }
            
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Verificar si una columna tiene valores distintos
     */
    private function hasDistinctValues($tableName, $columnName)
    {
        try {
            $count = DB::table($tableName)
                ->selectRaw("COUNT(DISTINCT `$columnName`) as distinct_count")
                ->first();
            
            return $count && $count->distinct_count > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Obtener valor mínimo de una columna
     */
    private function getMinValue($tableName, $columnName)
    {
        try {
            $result = DB::table($tableName)
                ->selectRaw("MIN(`$columnName`) as min_value")
                ->first();
            
            return $result ? $result->min_value : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Obtener valor máximo de una columna
     */
    private function getMaxValue($tableName, $columnName)
    {
        try {
            $result = DB::table($tableName)
                ->selectRaw("MAX(`$columnName`) as max_value")
                ->first();
            
            return $result ? $result->max_value : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Obtener valores de muestra de una columna
     */
    private function getSampleValues($tableName, $columnName, $limit = 10)
    {
        try {
            $values = DB::table($tableName)
                ->select($columnName)
                ->whereNotNull($columnName)
                ->distinct()
                ->limit($limit)
                ->pluck($columnName)
                ->toArray();
            
            return $values;
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Obtener operadores disponibles para un tipo de dato
     */
    public function getOperatorsForType($type)
    {
        $operators = [
            'text' => ['=', '!=', 'LIKE', 'NOT LIKE', 'IS NULL', 'IS NOT NULL', 'IN', 'NOT IN', 'REGEXP', 'SOUNDS LIKE'],
            'number' => ['=', '!=', '>', '<', '>=', '<=', 'BETWEEN', 'NOT BETWEEN', 'IS NULL', 'IS NOT NULL', 'IN', 'NOT IN', 'MOD()'],
            'date' => ['=', '!=', '>', '<', '>=', '<=', 'BETWEEN', 'NOT BETWEEN', 'IS NULL', 'IS NOT NULL', 'DATE()', 'YEAR()', 'MONTH()', 'DAY()'],
            'boolean' => ['=', '!=', 'IS NULL', 'IS NOT NULL'],
            'json' => ['=', '!=', 'IS NULL', 'IS NOT NULL', 'JSON_CONTAINS', 'JSON_SEARCH']
        ];
        
        return $operators[$type] ?? $operators['text'];
    }

    /**
     * Ejecutar un reporte
     */
    public function execute(Report $report, array $filters = [], array $parameters = [], int $limit = 100, int $offset = 0)
    {
        try {
            // Para reportes con SQL personalizado, en algunos flujos el frontend envía los valores
            // en `filters` (y no en `parameters`). Si `parameters` viene vacío, usar `filters`.
            $effectiveParameters = !empty($parameters) ? $parameters : $filters;

            // Si el reporte tiene custom_sql (SQL o Visual), usar executeCustomSQL
            if ($report->custom_sql && !empty(trim($report->custom_sql))) {
                $data = $this->executeCustomSQL($report, $effectiveParameters);
                return $this->formatResult($data, $report, $limit, $offset);
            } else {
                // Fallback al método original para reportes visuales sin custom_sql
                if ($report->is_sql) {
                    $data = $this->executeCustomSQL($report, $effectiveParameters);
                } else {
                    $data = $this->executeVisualReport($report, $filters);
                }
                return $this->formatResult($data, $report, $limit, $offset);
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'errors' => [$e->getMessage()],
                'data' => []
            ];
        }
    }

    /**
     * Formatear resultado para el frontend
     */
    private function formatResult($data, Report $report, int $limit, int $offset)
    {
        $total = count($data);
        $paginatedData = array_slice($data, $offset, $limit);
        
        // Generar columnas basadas en los datos
        $columns = [];
        if (!empty($paginatedData)) {
            $firstRow = (array) $paginatedData[0];
            foreach ($firstRow as $field => $value) {
                $columns[] = [
                    'field' => $field,
                    'title' => $this->generateFriendlyTitle($field),
                    'sortable' => true,
                    'filterable' => true
                ];
            }
        }
        
        return [
            'success' => true,
            'data' => $paginatedData,
            'columns' => $columns,
            'pagination' => [
                'total' => $total,
                'limit' => $limit,
                'offset' => $offset,
                'pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * Generar título amigable para una columna
     */
    private function generateFriendlyTitle($field)
    {
        $friendlyName = str_replace('_', ' ', $field);
        $friendlyName = ucwords(strtolower($friendlyName));
        
        $translations = [
            'Id' => 'ID',
            'Created At' => 'Fecha de Creación',
            'Updated At' => 'Fecha de Actualización',
            'Deleted At' => 'Fecha de Eliminación',
            'Email' => 'Correo Electrónico',
            'Password' => 'Contraseña',
            'Remember Token' => 'Token de Recordatorio',
            'Email Verified At' => 'Email Verificado',
            'Nombre' => 'Nombre',
            'Apellido' => 'Apellido',
            'Cedula' => 'Cédula',
            'Telefono' => 'Teléfono',
            'Direccion' => 'Dirección',
            'Estado' => 'Estado',
            'Ciudad' => 'Ciudad',
            'Pais' => 'País',
            'Fecha Nacimiento' => 'Fecha de Nacimiento',
            'Sexo' => 'Sexo',
            'Nacionalidad' => 'Nacionalidad',
            'Estado Civil' => 'Estado Civil',
            'Ocupacion' => 'Ocupación',
            'Empresa' => 'Empresa',
            'Cargo' => 'Cargo',
            'Salario' => 'Salario',
            'Activo' => 'Activo',
            'Activa' => 'Activa',
            'User Id' => 'Usuario',
            'Modulo Id' => 'Módulo',
            'Categoria Id' => 'Categoría',
            'Tipo Id' => 'Tipo'
        ];
        
        return $translations[$friendlyName] ?? $friendlyName;
    }

    /**
     * Ejecutar reporte SQL personalizado
     */
    private function executeCustomSQL(Report $report, array $parameters = [])
    {
        try {
            $sql = trim((string) $report->custom_sql);

            // Normalizar ';' al final (evita problemas en prepare/bind)
            $sql = preg_replace('/;+(?=\s*\)*\s*$)/', '', $sql);
            $sql = trim($sql);

            // Evitar múltiples sentencias
            if (str_contains($sql, ';')) {
                throw new \Exception('La consulta SQL no puede contener ";" en el medio. Elimina el punto y coma del SQL.');
            }

            // Validar que sea solo SELECT
            $upper = strtoupper(ltrim($sql));
            if (!str_starts_with($upper, 'SELECT')) {
                throw new \Exception('Solo se permiten consultas SELECT');
            }
            $dangerousKeywords = ['DROP', 'DELETE', 'UPDATE', 'INSERT', 'CREATE', 'ALTER', 'TRUNCATE'];
            foreach ($dangerousKeywords as $keyword) {
                if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $sql)) {
                    throw new \Exception('La consulta SQL contiene comandos no permitidos');
                }
            }

            // Construir bindings de forma segura (soporta varios formatos de entrada)
            $bindings = [];

            // A) Formato lista: [ ['parameter'=>'desde','value'=>'...'], ... ]
            // B) Formato lista alterno: [ ['name'=>'desde','value'=>'...'], ... ]
            // C) Formato mapa: [ 'desde' => '...', 'hasta' => '...' ]
            foreach ($parameters as $k => $v) {
                if (is_array($v) && (isset($v['parameter']) || isset($v['name'])) && array_key_exists('value', $v)) {
                    $name = (string) ($v['parameter'] ?? $v['name']);
                    $name = ltrim($name, ':');
                    $bindings[$name] = $v['value'];
                    continue;
                }
                if (is_string($k)) {
                    $bindings[ltrim($k, ':')] = $v;
                }
            }

            // Fallback: aplicar valores por defecto guardados en el reporte (sql_parameters)
            // Estructura: [{name,type,required,description,default_value}, ...]
            $definitions = is_array($report->sql_parameters) ? $report->sql_parameters : [];
            foreach ($definitions as $def) {
                $name = isset($def['name']) ? (string) $def['name'] : null;
                if (!$name) {
                    continue;
                }
                $name = ltrim($name, ':');
                if (array_key_exists($name, $bindings)) {
                    continue;
                }
                if (array_key_exists('default_value', $def) && $def['default_value'] !== null && $def['default_value'] !== '') {
                    $bindings[$name] = $def['default_value'];
                }
            }

            // Validar que existan bindings para todos los placeholders del SQL
            preg_match_all('/:([a-zA-Z_][a-zA-Z0-9_]*)/', $sql, $matches);
            $placeholders = array_values(array_unique($matches[1] ?? []));
            $missing = [];
            foreach ($placeholders as $ph) {
                if (!array_key_exists($ph, $bindings)) {
                    $missing[] = $ph;
                }
            }
            if (!empty($missing)) {
                throw new \Exception('Faltan parámetros requeridos: ' . implode(', ', $missing));
            }

            // Normalizar fechas comunes (desde/hasta) si vienen como string
            foreach (['desde', 'hasta'] as $dateKey) {
                if (array_key_exists($dateKey, $bindings) && $bindings[$dateKey] !== null && $bindings[$dateKey] !== '') {
                    try {
                        $bindings[$dateKey] = \Carbon\Carbon::parse($bindings[$dateKey])->format('Y-m-d');
                    } catch (\Throwable $e) {
                        // dejar tal cual si no parsea
                    }
                }
            }

            $results = DB::select($sql, $bindings);
            return $results;
            
        } catch (\Exception $e) {
            throw new \Exception('Error al ejecutar SQL personalizado: ' . $e->getMessage());
        }
    }

    /**
     * Ejecutar reporte visual
     */
    private function executeVisualReport(Report $report, array $filters = [])
    {
        try {
            $query = DB::table($report->main_table);

            // Aplicar joins configurados en el generador visual
            $joins = $report->joins ?? $report->selected_joins ?? [];
            if (is_string($joins)) {
                $decoded = json_decode($joins, true);
                $joins = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
            }
            if (is_array($joins)) {
                foreach ($joins as $join) {
                    $tipo = strtoupper($join['tipo'] ?? 'LEFT JOIN');
                    $tabla = $join['tabla_relacionada'] ?? null;
                    $campoLocal = $join['campo_local'] ?? null;
                    $campoForaneo = $join['campo_foraneo'] ?? 'id';

                    if (!$tabla || !$campoLocal) {
                        continue;
                    }

                    $left = $report->main_table . '.' . $campoLocal;
                    $right = $tabla . '.' . $campoForaneo;

                    if ($tipo === 'INNER JOIN' || $tipo === 'INNER') {
                        $query->join($tabla, $left, '=', $right);
                    } else {
                        $query->leftJoin($tabla, $left, '=', $right);
                    }
                }
            }
            
            // Aplicar filtros del reporte
            $this->applyReportFilters($query, $report->default_filters ?? []);
            
            // Aplicar filtros dinámicos
            $this->applyDynamicFilters($query, $filters);
            
            // Aplicar ordenamiento
            $this->applyOrdering($query, $report->default_sort_by ?? []);
            
            // Seleccionar columnas
            $columns = $report->selected_columns ?? ['*'];
            if (is_string($columns)) {
                $decoded = json_decode($columns, true);
                $columns = json_last_error() === JSON_ERROR_NONE ? $decoded : ['*'];
            }
            if ($columns !== ['*']) {
                $normalizedColumns = array_map(function ($col) use ($report) {
                    // Si ya viene con punto, alias o función, dejar igual
                    if (strpos($col, '.') !== false || stripos($col, ' as ') !== false || strpos($col, '(') !== false) {
                        return $col;
                    }
                    return $report->main_table . '.' . $col;
                }, $columns);
                $query->select($normalizedColumns);
            }
            
            $results = $query->get();
            return $results;
            
        } catch (\Exception $e) {
            throw new \Exception('Error al ejecutar reporte visual: ' . $e->getMessage());
        }
    }

    /**
     * Aplicar filtros guardados en el reporte
     */
    private function applyReportFilters($query, array $filters)
    {
        foreach ($filters as $filter) {
            if (isset($filter['campo']) && isset($filter['operador'])) {
                $this->applyComplexFilter($query, $filter);
            }
        }
    }

    /**
     * Aplicar filtros dinámicos del usuario
     */
    private function applyDynamicFilters($query, array $filters)
    {
        foreach ($filters as $filter) {
            if (isset($filter['campo']) && isset($filter['operador'])) {
                $this->applyComplexFilter($query, $filter);
            }
        }
    }

    /**
     * Aplicar un filtro complejo
     */
    private function applyComplexFilter($query, array $filter)
    {
        $campo = $filter['campo'];
        $operador = $filter['operador'];
        $valor = $filter['valor'] ?? null;
        
        switch ($operador) {
            case '=':
            case '!=':
            case '>':
            case '<':
            case '>=':
            case '<=':
                $query->where($campo, $operador, $valor);
                break;
                
            case 'LIKE':
                $query->where($campo, 'LIKE', "%$valor%");
                break;
                
            case 'NOT LIKE':
                $query->where($campo, 'NOT LIKE', "%$valor%");
                break;
                
            case 'IS NULL':
                $query->whereNull($campo);
                break;
                
            case 'IS NOT NULL':
                $query->whereNotNull($campo);
                break;
                
            case 'IN':
                $valores = is_array($valor) ? $valor : explode(',', $valor);
                $query->whereIn($campo, $valores);
                break;
                
            case 'NOT IN':
                $valores = is_array($valor) ? $valor : explode(',', $valor);
                $query->whereNotIn($campo, $valores);
                break;
                
            case 'BETWEEN':
                if (is_array($valor) && count($valor) >= 2) {
                    $query->whereBetween($campo, [$valor[0], $valor[1]]);
                }
                break;
                
            case 'NOT BETWEEN':
                if (is_array($valor) && count($valor) >= 2) {
                    $query->whereNotBetween($campo, [$valor[0], $valor[1]]);
                }
                break;
        }
    }

    /**
     * Aplicar ordenamiento
     */
    private function applyOrdering($query, array $ordering)
    {
        foreach ($ordering as $order) {
            if (isset($order['campo']) && isset($order['direccion'])) {
                $query->orderBy($order['campo'], $order['direccion']);
            }
        }
    }
}
