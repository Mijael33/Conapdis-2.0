<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Query\Builder;
use Exception;

class ReportService
{
    /**
     * Valida la configuración del reporte.
     * @param Report $report
     * @return array
     */
    public function validateConfig(Report $report)
    {
        $errors = [];
        
        // Validar que la tabla principal existe
        if (!Schema::hasTable($report->main_table)) {
            $errors[] = "La tabla principal '{$report->main_table}' no existe.";
        }
        
        // Validar columnas seleccionadas
        if (!empty($report->selected_columns)) {
            foreach ($report->selected_columns as $column) {
                $columnName = $column['column'] ?? $column;
                if (strpos($columnName, '.') !== false) {
                    // Es una columna de join, validar más tarde
                    continue;
                }
                
                if (!Schema::hasColumn($report->main_table, $columnName)) {
                    $errors[] = "La columna '{$columnName}' no existe en '{$report->main_table}'.";
                }
            }
        }
        
        // Validar joins
        if (!empty($report->joins)) {
            foreach ($report->joins as $join) {
                if (!Schema::hasTable($join['tabla_relacionada'])) {
                    $errors[] = "La tabla relacionada '{$join['tabla_relacionada']}' no existe.";
                }
            }
        }
        
        return $errors;
    }

    /**
     * Ejecuta el reporte con filtros adicionales
     * @param Report $report
     * @param array $filters
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function execute(Report $report, array $filters = [], int $limit = 100, int $offset = 0)
    {
        try {
            // Validar configuración primero
            $configErrors = $this->validateConfig($report);
            if (!empty($configErrors)) {
                return [
                    'success' => false,
                    'errors' => $configErrors,
                    'data' => []
                ];
            }

            $query = $this->buildQuery($report, $filters);
            
            // Obtener total de registros para paginación
            $total = $query->count();
            
            // Aplicar paginación
            $data = $query->offset($offset)->limit($limit)->get();
            
            $columnInfo = $this->getColumnInfo($report);
            
            // Debug temporal para inspeccionar estructura
            \Log::info('Debug ReportService execute', [
                'report_id' => $report->id,
                'data_count' => $data->count(),
                'first_row_keys' => $data->isNotEmpty() ? array_keys((array) $data->first()) : [],
                'columns_info' => $columnInfo,
                'generated_sql' => $query->toSql()
            ]);
            
            return [
                'success' => true,
                'data' => $data,
                'pagination' => [
                    'total' => $total,
                    'limit' => $limit,
                    'offset' => $offset,
                    'pages' => ceil($total / $limit)
                ],
                'columns' => $columnInfo,
                'generated_sql' => $query->toSql(),
                'debug_info' => [
                    'first_row_keys' => $data->isNotEmpty() ? array_keys((array) $data->first()) : [],
                    'expected_fields' => array_column($columnInfo, 'field')
                ]
            ];

        } catch (Exception $e) {
            // Log del error para debugging
            \Log::error('Error ejecutando reporte', [
                'report_id' => $report->id,
                'report_name' => $report->name,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'errors' => [
                    'Error al ejecutar el reporte: ' . $e->getMessage(),
                    'Reporte: ' . $report->name,
                    'Tabla principal: ' . $report->main_table
                ],
                'data' => [],
                'debug_sql' => $this->generateSQLPreview($report, $filters)
            ];
        }
    }

    /**
     * Construye el query dinámico
     * @param Report $report
     * @param array $filters
     * @return Builder
     */
    private function buildQuery(Report $report, array $filters = [])
    {
        $query = DB::table($report->main_table);

        // Aplicar JOINs
        $this->applyJoins($query, $report);
        
        // Seleccionar columnas
        $this->applySelectColumns($query, $report);
        
        // Aplicar filtros por defecto del reporte
        $this->applyDefaultFilters($query, $report);
        
        // Aplicar filtros dinámicos recibidos
        $this->applyDynamicFilters($query, $filters, $report);
        
        // Aplicar ordenamiento por defecto
        $this->applyDefaultSorting($query, $report);
        
        return $query;
    }

    /**
     * Aplica los JOINs definidos en el reporte
     */
    private function applyJoins(Builder $query, Report $report)
    {
        if (empty($report->joins)) {
            return;
        }

        foreach ($report->joins as $join) {
            $type = strtolower($join['tipo'] ?? 'left');
            $table = $join['tabla_relacionada'];
            $localKey = $report->main_table . '.' . $join['campo_local'];
            $foreignKey = $table . '.' . ($join['campo_foraneo'] ?? 'id');
            
            switch ($type) {
                case 'inner':
                    $query->join($table, $localKey, '=', $foreignKey);
                    break;
                case 'right':
                    $query->rightJoin($table, $localKey, '=', $foreignKey);
                    break;
                case 'left':
                default:
                    $query->leftJoin($table, $localKey, '=', $foreignKey);
                    break;
            }
        }
    }

    /**
     * Aplica la selección de columnas
     */
    private function applySelectColumns(Builder $query, Report $report)
    {
        if (empty($report->selected_columns)) {
            $query->select($report->main_table . '.*');
            return;
        }

        $selectColumns = [];
        foreach ($report->selected_columns as $column) {
            $columnName = $column['column'] ?? $column;
            $customAlias = $column['alias_sql'] ?? null;
            
            // Asegurar que la columna tenga el prefijo de tabla correcto
            $fullColumnName = $this->normalizeColumnName($columnName, $report);
            
            // Generar alias consistente
            $alias = $this->generateColumnAlias($columnName, $customAlias);
            
            // Siempre usar alias para evitar problemas de mapeo
            $selectColumns[] = DB::raw("{$fullColumnName} AS {$alias}");
        }
        
        $query->select($selectColumns);
    }

    /**
     * Genera un alias consistente para las columnas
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
     * Normaliza el nombre de la columna asegurando el prefijo de tabla correcto
     */
    private function normalizeColumnName(string $columnName, Report $report)
    {
        // Si ya tiene prefijo de tabla, devolverlo tal como está
        if (strpos($columnName, '.') !== false) {
            return $columnName;
        }
        
        // Verificar si la columna pertenece a alguna tabla relacionada
        if (!empty($report->joins)) {
            foreach ($report->joins as $join) {
                $joinTable = $join['tabla_relacionada'];
                
                // Verificar si la columna existe en la tabla relacionada
                if (Schema::hasTable($joinTable) && Schema::hasColumn($joinTable, $columnName)) {
                    // Verificar si también existe en la tabla principal
                    if (Schema::hasTable($report->main_table) && Schema::hasColumn($report->main_table, $columnName)) {
                        // Si existe en ambas, especificar la tabla principal para evitar ambigüedad
                        return $report->main_table . '.' . $columnName;
                    }
                    // Si solo existe en la tabla relacionada
                    return $joinTable . '.' . $columnName;
                }
            }
        }
        
        // Si no se encontró en tablas relacionadas, asumir que es de la tabla principal
        return $report->main_table . '.' . $columnName;
    }

    /**
     * Aplica filtros por defecto del reporte
     */
    private function applyDefaultFilters(Builder $query, Report $report)
    {
        if (empty($report->default_filters)) {
            return;
        }

        foreach ($report->default_filters as $filter) {
            $column = $filter['columna'] ?? null;
            $operator = $filter['operador'] ?? '=';
            $value = $filter['valor'] ?? null;
            
            if (!$column || $value === null || $value === '') {
                continue;
            }
            
            // Normalizar el nombre de la columna
            $normalizedColumn = $this->normalizeColumnName($column, $report);
            $this->applyFilter($query, $normalizedColumn, $operator, $value);
        }
    }

    /**
     * Aplica filtros dinámicos recibidos en la ejecución
     */
    private function applyDynamicFilters(Builder $query, array $filters, Report $report)
    {
        foreach ($filters as $column => $filter) {
            // Normalizar el nombre de la columna
            $normalizedColumn = $this->normalizeColumnName($column, $report);
            
            if (is_array($filter)) {
                // Filtro avanzado (rango de fechas, números, etc.)
                $this->applyAdvancedFilter($query, $normalizedColumn, $filter);
            } else {
                // Filtro simple (texto, select)
                if ($filter !== null && $filter !== '') {
                    $this->applyFilter($query, $normalizedColumn, 'LIKE', $filter);
                }
            }
        }
    }

    /**
     * Aplica filtros avanzados (rangos, etc.)
     */
    private function applyAdvancedFilter(Builder $query, string $column, array $filter)
    {
        $type = $filter['type'] ?? null;
        
        switch ($type) {
            case 'daterange':
                $start = $filter['start'] ?? null;
                $end = $filter['end'] ?? null;
                
                if ($start && $end) {
                    $query->whereBetween($column, [$start, $end]);
                } elseif ($start) {
                    $query->where($column, '>=', $start);
                } elseif ($end) {
                    $query->where($column, '<=', $end);
                }
                break;
                
            case 'numberrange':
                $min = $filter['min'] ?? null;
                $max = $filter['max'] ?? null;
                
                if ($min !== null && $max !== null) {
                    $query->whereBetween($column, [$min, $max]);
                } elseif ($min !== null) {
                    $query->where($column, '>=', $min);
                } elseif ($max !== null) {
                    $query->where($column, '<=', $max);
                }
                break;
                
            default:
                // Filtro complejo tradicional
                $operator = $filter['operator'] ?? '=';
                $value = $filter['value'] ?? null;
                
                if ($value !== null && $value !== '') {
                    $this->applyFilter($query, $column, $operator, $value);
                }
                break;
        }
    }

    /**
     * Aplica un filtro individual
     */
    private function applyFilter(Builder $query, string $column, string $operator, $value)
    {
        switch (strtoupper($operator)) {
            case 'LIKE':
                $query->where($column, 'LIKE', "%{$value}%");
                break;
            case 'NOT LIKE':
                $query->where($column, 'NOT LIKE', "%{$value}%");
                break;
            case 'IN':
                $values = is_array($value) ? $value : explode(',', $value);
                $query->whereIn($column, $values);
                break;
            case 'NOT IN':
                $values = is_array($value) ? $value : explode(',', $value);
                $query->whereNotIn($column, $values);
                break;
            case 'BETWEEN':
                if (is_array($value) && count($value) === 2) {
                    $query->whereBetween($column, $value);
                }
                break;
            case 'IS NULL':
                $query->whereNull($column);
                break;
            case 'IS NOT NULL':
                $query->whereNotNull($column);
                break;
            default:
                $query->where($column, $operator, $value);
                break;
        }
    }

    /**
     * Aplica ordenamiento por defecto
     */
    private function applyDefaultSorting(Builder $query, Report $report)
    {
        if (empty($report->default_sort_by)) {
            return;
        }

        foreach ($report->default_sort_by as $sort) {
            $column = $sort['columna'] ?? null;
            $direction = $sort['direccion'] ?? 'ASC';
            
            if ($column) {
                // Normalizar el nombre de la columna
                $normalizedColumn = $this->normalizeColumnName($column, $report);
                $query->orderBy($normalizedColumn, $direction);
            }
        }
    }

    /**
     * Obtiene información de columnas para el frontend
     */
    private function getColumnInfo(Report $report)
    {
        $columns = [];
        
        if (!empty($report->selected_columns)) {
            foreach ($report->selected_columns as $column) {
                $columnName = $column['column'] ?? $column;
                $alias = $column['alias'] ?? null;
                $aliasSql = $column['alias_sql'] ?? null;
                
                // Determinar el campo correcto para el frontend
                $fieldName = $this->getFieldNameForFrontend($columnName, $aliasSql, $report);
                
                // Generar título amigable si no hay alias definido
                $title = $this->generateFriendlyTitle($alias, $columnName);
                
                $columns[] = [
                    'field' => $fieldName,
                    'title' => $title,
                    'sortable' => true,
                    'filterable' => true
                ];
            }
        }
        
        return $columns;
    }

    /**
     * Genera un título amigable para mostrar al usuario
     */
    private function generateFriendlyTitle(?string $alias, string $columnName)
    {
        // Si hay alias definido y no está vacío, usarlo
        if ($alias && !empty(trim($alias))) {
            return trim($alias);
        }
        
        // Si no hay alias, generar uno amigable a partir del nombre de columna
        $friendlyName = $columnName;
        
        // Quitar prefijo de tabla si existe
        if (strpos($friendlyName, '.') !== false) {
            $parts = explode('.', $friendlyName);
            $friendlyName = end($parts);
        }
        
        // Convertir snake_case a Title Case
        $friendlyName = str_replace('_', ' ', $friendlyName);
        $friendlyName = ucwords(strtolower($friendlyName));
        
        // Traducciones específicas para campos comunes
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
        
        // Aplicar traducción si existe
        foreach ($translations as $en => $es) {
            if (strcasecmp($friendlyName, $en) === 0) {
                return $es;
            }
        }
        
        return $friendlyName;
    }

    /**
     * Determina el nombre del campo correcto para el frontend
     * Debe coincidir exactamente con generateColumnAlias()
     */
    private function getFieldNameForFrontend(string $columnName, ?string $aliasSql, Report $report)
    {
        // Usar la misma lógica que generateColumnAlias para consistencia
        return $this->generateColumnAlias($columnName, $aliasSql);
    }

    /**
     * Genera SQL preview sin ejecutar
     * @param Report $report
     * @param array $filters
     * @return string
     */
    public function generateSQLPreview(Report $report, array $filters = [])
    {
        try {
            $query = $this->buildQuery($report, $filters);
            return $query->toSql();
        } catch (Exception $e) {
            return "Error generando SQL: " . $e->getMessage();
        }
    }

    /**
     * Exporta reporte a array para Excel/CSV
     * @param Report $report
     * @param array $filters
     * @return array
     */
    public function exportData(Report $report, array $filters = [])
    {
        $result = $this->execute($report, $filters, 10000, 0); // Sin límite para export
        
        if (!$result['success']) {
            return [];
        }
        
        // Convertir colección de objetos stdClass a array
        return $result['data']->map(function($item) {
            return (array) $item;
        })->toArray();
    }

    /**
     * Construye un query para obtener valores únicos de una columna
     */
    public function buildQueryForValues(Report $report, string $column)
    {
        $query = DB::table($report->main_table);
        
        // Aplicar JOINs si la columna pertenece a una tabla relacionada
        $this->applyJoins($query, $report);
        
        // Normalizar nombre de columna
        $normalizedColumn = $this->normalizeColumnName($column, $report);
        
        return $query->select($normalizedColumn . ' as ' . $column);
    }

    /**
     * Obtiene metadata detallada de las columnas para filtros inteligentes
     */
    public function getColumnMetadata(Report $report)
    {
        $metadata = [];
        
        if (!empty($report->selected_columns)) {
            foreach ($report->selected_columns as $column) {
                $columnName = $column['column'] ?? $column;
                $alias = $column['alias'] ?? null;
                $aliasSql = $column['alias_sql'] ?? null;
                
                // Determinar el nombre del campo para el frontend
                $fieldName = $this->getFieldNameForFrontend($columnName, $aliasSql, $report);
                
                // Detectar tipo de dato
                $dataType = $this->detectColumnDataType($columnName, $report);
                
                // Determinar tipo de filtro recomendado
                $filterType = $this->determineFilterType($columnName, $dataType);
                
                $metadata[] = [
                    'field' => $fieldName,
                    'column' => $columnName,
                    'title' => $this->generateFriendlyTitle($alias, $columnName),
                    'data_type' => $dataType,
                    'filter_type' => $filterType,
                    'sortable' => true,
                    'filterable' => true,
                    'has_unique_values' => $this->shouldUseUniqueValues($dataType, $filterType)
                ];
            }
        }
        
        return ['columns' => $metadata];
    }

    /**
     * Detecta el tipo de dato de una columna
     */
    private function detectColumnDataType(string $columnName, Report $report)
    {
        // Extraer tabla y columna
        if (strpos($columnName, '.') !== false) {
            list($table, $column) = explode('.', $columnName, 2);
        } else {
            $table = $report->main_table;
            $column = $columnName;
        }
        
        try {
            // Verificar si la tabla existe
            if (!Schema::hasTable($table)) {
                return 'text';
            }
            
            // Obtener información de la columna
            $columnType = Schema::getColumnType($table, $column);
            
            // Mapear tipos de Laravel a tipos semánticos
            switch (strtolower($columnType)) {
                case 'integer':
                case 'bigint':
                case 'smallint':
                case 'tinyint':
                case 'mediumint':
                    return 'integer';
                    
                case 'decimal':
                case 'float':
                case 'double':
                    return 'decimal';
                    
                case 'date':
                    return 'date';
                    
                case 'datetime':
                case 'timestamp':
                    return 'datetime';
                    
                case 'time':
                    return 'time';
                    
                case 'boolean':
                case 'tinyint(1)':
                    return 'boolean';
                    
                case 'json':
                    return 'json';
                    
                default:
                    // Para tipos de texto, hacer detección semántica
                    return $this->detectSemanticType($column);
            }
            
        } catch (Exception $e) {
            // Si hay error, hacer detección semántica
            return $this->detectSemanticType($column);
        }
    }

    /**
     * Detecta el tipo semántico basado en el nombre de la columna
     */
    private function detectSemanticType(string $column)
    {
        $column = strtolower($column);
        
        // Fechas
        if (preg_match('/(fecha|date|_at|created|updated|deleted)/', $column)) {
            return 'datetime';
        }
        
        // IDs y claves foráneas
        if (preg_match('/_id$|^id$/', $column)) {
            return 'foreign_key';
        }
        
        // Booleanos
        if (preg_match('/^(is_|has_|can_|active|enabled|disabled|visible)/', $column)) {
            return 'boolean';
        }
        
        // Emails
        if (preg_match('/(email|correo|mail)/', $column)) {
            return 'email';
        }
        
        // Teléfonos
        if (preg_match('/(phone|telefono|movil|celular)/', $column)) {
            return 'phone';
        }
        
        // URLs
        if (preg_match('/(url|link|website|sitio)/', $column)) {
            return 'url';
        }
        
        // Números
        if (preg_match('/(cantidad|numero|num|edad|anio|ano|year|count)/', $column)) {
            return 'integer';
        }
        
        // Dinero
        if (preg_match('/(monto|precio|price|cost|valor|total|amount|salary|salario)/', $column)) {
            return 'currency';
        }
        
        // Estados y categorías (campos que suelen tener valores limitados)
        if (preg_match('/(estado|status|type|tipo|categoria|category|nivel|level|priority|prioridad)/', $column)) {
            return 'category';
        }
        
        return 'text';
    }

    /**
     * Determina el tipo de filtro más apropiado para una columna
     */
    private function determineFilterType(string $columnName, string $dataType)
    {
        switch ($dataType) {
            case 'boolean':
                return 'select'; // Dropdown con Sí/No
                
            case 'date':
            case 'datetime':
                return 'daterange'; // Selector de rango de fechas
                
            case 'integer':
            case 'decimal':
            case 'currency':
                return 'numberrange'; // Rango numérico (desde - hasta)
                
            case 'foreign_key':
            case 'category':
                return 'select'; // Dropdown con valores únicos
                
            case 'email':
            case 'phone':
            case 'url':
                return 'autocomplete'; // Campo con autocompletado
                
            default:
                // Para texto, decidir entre autocompletado o campo libre
                return $this->isLikelyLimitedValues($columnName) ? 'autocomplete' : 'text';
        }
    }

    /**
     * Determina si una columna probablemente tiene valores limitados
     */
    private function isLikelyLimitedValues(string $columnName)
    {
        $column = strtolower($columnName);
        
        // Campos que típicamente tienen valores limitados
        $limitedValuePatterns = [
            'nombre', 'apellido', 'ciudad', 'estado', 'pais', 'nacionalidad',
            'profesion', 'ocupacion', 'cargo', 'empresa', 'institution',
            'departamento', 'area', 'division', 'genero', 'sexo'
        ];
        
        foreach ($limitedValuePatterns as $pattern) {
            if (strpos($column, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Determina si se deben cargar valores únicos para filtros dropdown
     */
    private function shouldUseUniqueValues(string $dataType, string $filterType)
    {
        return in_array($filterType, ['select', 'autocomplete']);
    }
}
