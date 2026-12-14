<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    // Formulario de creación
    public function create(Request $request)
    {
        $modulos = \App\Models\Modulo::orderBy('name')->get();
        $tablasPrincipales = \App\Models\TableSetting::where('es_principal', 1)->pluck('nombre_tabla')->toArray();
        $tablasSecundarias = \App\Models\TableSetting::where('es_principal', 0)->pluck('nombre_tabla')->toArray();
        $todasTablas = array_merge($tablasPrincipales, $tablasSecundarias);
        $camposPorTabla = [];
        foreach ($todasTablas as $tabla) {
            try {
                $camposPorTabla[$tabla] = \DB::getSchemaBuilder()->getColumnListing($tabla);
            } catch (\Exception $e) {
                $camposPorTabla[$tabla] = [];
            }
        }
        $relaciones = [];
        foreach ($todasTablas as $tabla) {
            $relaciones[$tabla] = [];
            foreach ($camposPorTabla[$tabla] as $campo) {
                if (preg_match('/_id$/', $campo)) {
                    $relacionada = preg_replace('/_id$/', '', $campo);
                    $posibles = [
                        $relacionada,
                        $relacionada . 's',
                        $relacionada . 'es',
                        ucfirst($relacionada),
                        ucfirst($relacionada) . 's',
                        ucfirst($relacionada) . 'es',
                    ];
                    foreach ($posibles as $posibleTabla) {
                        if (in_array($posibleTabla, $todasTablas)) {
                            $relaciones[$tabla][] = [
                                'tipo' => 'LEFT JOIN',
                                'tabla_relacionada' => $posibleTabla,
                                'campo_local' => $campo,
                                'campo_foraneo' => 'id',
                            ];
                            break;
                        }
                    }
                }
            }
        }

        // Si es una petición AJAX para cargar formulario específico
        if ($request->ajax()) {
            $type = $request->query('type', 'visual');
            
            if ($type === 'sql') {
                return view('admin.template-config._form-sql', [
                    'action' => route('admin.reportes.store'),
                    'method' => 'POST',
                    'reporte' => null,
                    'modulos' => $modulos,
                ]);
            } else {
                return view('admin.template-config._form-visual', [
                    'action' => route('admin.reportes.store'),
                    'method' => 'POST',
                    'reporte' => null,
                    'modulos' => $modulos,
                    'tablasPrincipales' => $tablasPrincipales,
                    'camposPorTabla' => $camposPorTabla,
                    'relaciones' => $relaciones,
                ]);
            }
        }

        // Vista principal con modal de selección
        return view('admin.template-config.create', [
            'modulos' => $modulos,
            'tablasPrincipales' => $tablasPrincipales,
            'camposPorTabla' => $camposPorTabla,
            'relaciones' => $relaciones,
        ]);
    }

    // Formulario de edición
    public function edit(Request $request, $id)
    {
        $reporte = Report::findOrFail($id);
        $modulos = \App\Models\Modulo::orderBy('name')->get();
        $tablasPrincipales = \App\Models\TableSetting::where('es_principal', 1)->pluck('nombre_tabla')->toArray();
        $tablasSecundarias = \App\Models\TableSetting::where('es_principal', 0)->pluck('nombre_tabla')->toArray();
        $todasTablas = array_merge($tablasPrincipales, $tablasSecundarias);
        $camposPorTabla = [];
        foreach ($todasTablas as $tabla) {
            try {
                $camposPorTabla[$tabla] = \DB::getSchemaBuilder()->getColumnListing($tabla);
            } catch (\Exception $e) {
                $camposPorTabla[$tabla] = [];
            }
        }
        $relaciones = [];
        foreach ($todasTablas as $tabla) {
            $relaciones[$tabla] = [];
            foreach ($camposPorTabla[$tabla] as $campo) {
                if (preg_match('/_id$/', $campo)) {
                    $relacionada = preg_replace('/_id$/', '', $campo);
                    $posibles = [
                        $relacionada,
                        $relacionada . 's',
                        $relacionada . 'es',
                        ucfirst($relacionada),
                        ucfirst($relacionada) . 's',
                        ucfirst($relacionada) . 'es',
                    ];
                    foreach ($posibles as $posibleTabla) {
                        if (in_array($posibleTabla, $todasTablas)) {
                            $relaciones[$tabla][] = [
                                'tipo' => 'LEFT JOIN',
                                'tabla_relacionada' => $posibleTabla,
                                'campo_local' => $campo,
                                'campo_foraneo' => 'id',
                            ];
                            break;
                        }
                    }
                }
            }
        }

        // Si se especifica un tipo específico para cambiar, actualizar el reporte
        if ($request->has('type')) {
            $nuevoTipo = $request->query('type');
            if ($nuevoTipo === 'sql' && !$reporte->is_sql) {
                // Cambiar de visual a SQL
                $reporte->is_sql = true;
                $reporte->main_table = null;
                $reporte->selected_columns = [];
                $reporte->selected_joins = [];
                $reporte->default_filters = [];
                $reporte->default_sort_by = [];
                $reporte->custom_sql = null;
                $reporte->sql_description = null;
                $reporte->sql_parameters = null;
            } elseif ($nuevoTipo === 'visual' && $reporte->is_sql) {
                // Cambiar de SQL a visual
                $reporte->is_sql = false;
                $reporte->custom_sql = null;
                $reporte->sql_description = null;
                $reporte->sql_parameters = null;
            }
        }

        return view('admin.template-config.edit', [
            'reporte' => $reporte,
            'modulos' => $modulos,
            'tablasPrincipales' => $tablasPrincipales,
            'camposPorTabla' => $camposPorTabla,
            'relaciones' => $relaciones,
        ]);
    }



    // Listar reportes disponibles (para API y Admin)
    // Si la petición es API (espera JSON), retorna JSON filtrando por 'modulo' (query string)
    // Si es para Blade (admin), retorna la vista como antes
    public function index(Request $request)
    {
        // Si la petición espera JSON (API)
        if ($request->wantsJson() || $request->is('api/*') || $request->ajax()) {
            $query = Report::with('modulo');
            // Permitir filtro por 'modulo' (query string)
            $modulo = $request->query('modulo');
            if ($modulo) {
                $query->where('modulo_id', $modulo);
            }
            $reports = $query->where('is_active', true)->orderBy('name')->get();
            return \App\Http\Resources\ReportResource::collection($reports);
        }

        // Para la vista Blade (admin)
        $query = Report::query();
        if ($request->has('modulo_id')) {
            $query->where('modulo_id', $request->modulo_id);
        }
        $reports = $query->with('modulo')->orderByDesc('id')->get();
        $modulos = \App\Models\Modulo::orderBy('name')->get();
        $tablasPrincipales = \App\Models\TableSetting::where('es_principal', 1)->pluck('nombre_tabla')->toArray();
        $tablasSecundarias = \App\Models\TableSetting::where('es_principal', 0)->pluck('nombre_tabla')->toArray();
        $todasTablas = array_merge($tablasPrincipales, $tablasSecundarias);
        $camposPorTabla = [];
        foreach ($todasTablas as $tabla) {
            try {
                $camposPorTabla[$tabla] = \DB::getSchemaBuilder()->getColumnListing($tabla);
            } catch (\Exception $e) {
                $camposPorTabla[$tabla] = [];
            }
        }
        $relaciones = [];
        foreach ($todasTablas as $tabla) {
            $relaciones[$tabla] = [];
            foreach ($camposPorTabla[$tabla] as $campo) {
                if (preg_match('/_id$/', $campo)) {
                    $relacionada = preg_replace('/_id$/', '', $campo);
                    $posibles = [
                        $relacionada,
                        $relacionada . 's',
                        $relacionada . 'es',
                        ucfirst($relacionada),
                        ucfirst($relacionada) . 's',
                        ucfirst($relacionada) . 'es',
                    ];
                    foreach ($posibles as $posibleTabla) {
                        if (in_array($posibleTabla, $todasTablas)) {
                            $relaciones[$tabla][] = [
                                'tipo' => 'LEFT JOIN',
                                'tabla_relacionada' => $posibleTabla,
                                'campo_local' => $campo,
                                'campo_foraneo' => 'id',
                            ];
                            break;
                        }
                    }
                }
            }
        }
        return view('admin.template-config.index', [
            'reportes' => $reports,
            'modulos' => $modulos,
            'tablasPrincipales' => $tablasPrincipales,
            'camposPorTabla' => $camposPorTabla,
            'relaciones' => $relaciones,
        ]);
    }

    // Ver detalles de un reporte
    public function show(Request $request, $id)
    {
        $report = Report::with(['modulo'])->findOrFail($id);

        // Para consumo vía API/Angular/Vue, devolver la definición completa
        if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $report->id,
                    'name' => $report->name,
                    'modulo_id' => $report->modulo_id,
                    'is_active' => (bool) $report->is_active,
                    'is_sql' => (bool) $report->is_sql,
                    'custom_sql' => $report->is_sql ? $report->custom_sql : null,
                    'sql_parameters' => $report->is_sql ? ($report->sql_parameters ?? []) : [],
                    // Campos del generador visual (por compatibilidad)
                    'main_table' => $report->main_table,
                    'selected_columns' => $report->selected_columns,
                    'selected_joins' => $report->selected_joins ?? $report->joins ?? [],
                    'default_filters' => $report->default_filters,
                    'default_sort_by' => $report->default_sort_by,
                ],
            ]);
        }

        return new \App\Http\Resources\ReportResource($report);
    }

    // Ejecutar un reporte dinámico (visual o SQL)
    public function execute(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        // Compatibilidad: permitir tanto filtros (visual) como parámetros (SQL)
        $filters = $request->input('filters', []);
        $parameters = $request->input('parameters', []);
        if (is_string($filters)) {
            $decoded = json_decode($filters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $filters = $decoded;
            } else {
                $filters = [];
            }
        }
        if (is_string($parameters)) {
            $decoded = json_decode($parameters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $parameters = $decoded;
            } else {
                $parameters = [];
            }
        }
        if (is_string($filters)) {
            $decoded = json_decode($filters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $filters = $decoded;
            }
        }
        if (is_string($parameters)) {
            $decoded = json_decode($parameters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $parameters = $decoded;
            }
        }
        $limit = (int) $request->input('limit', 500);
        $offset = (int) $request->input('offset', 0);

        if ($report->is_sql) {
            $execution = $this->executeSqlReport($report, $parameters, $limit, $offset);
            return response()->json($execution);
        }

        $result = $this->reportService->execute($report, $filters);
        return response()->json($result);
    }

    /**
     * Prepara el SQL y los bindings para un reporte SQL personalizado.
     * Retorna ['success'=>true, 'sql'=>..., 'bindings'=>...] o ['success'=>false, 'errors'=>[...]]
     */
    private function prepareSqlReport(Report $report, array $inputParameters): array
    {
        $sql = trim((string) $report->custom_sql);

        // Normalizar: algunos reportes guardan ';' al final
        $sql = preg_replace('/;+(?=\s*\)*\s*$)/', '', $sql);
        $sql = trim($sql);

        // Evitar múltiples sentencias (seguridad)
        if (str_contains($sql, ';')) {
            return ['success' => false, 'errors' => ['La consulta SQL no puede contener ";" en el medio.']];
        }

        // Validaciones de seguridad
        $upper = strtoupper(ltrim($sql));
        if (!str_starts_with($upper, 'SELECT')) {
            return ['success' => false, 'errors' => ['Solo se permiten consultas SELECT.']];
        }
        $dangerousKeywords = ['DROP', 'DELETE', 'UPDATE', 'INSERT', 'CREATE', 'ALTER', 'TRUNCATE'];
        foreach ($dangerousKeywords as $keyword) {
            if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $sql)) {
                return ['success' => false, 'errors' => ['La consulta SQL contiene comandos no permitidos.']];
            }
        }

        // Quitar charset introducers (_utf8, _latin1, etc.) antes de :placeholders
        $sql = preg_replace('/_[a-zA-Z0-9]+\s+(?=:[a-zA-Z_])/', '', $sql);

        // Normalizar input del frontend
        $normalizedInput = [];
        foreach ($inputParameters as $k => $v) {
            if (is_array($v) && (isset($v['parameter']) || isset($v['name'])) && array_key_exists('value', $v)) {
                $name = (string) ($v['parameter'] ?? $v['name']);
                $normalizedInput[ltrim($name, ':')] = $v['value'];
            } elseif (is_string($k)) {
                $normalizedInput[ltrim($k, ':')] = $v;
            }
        }

        // Auto-detectar TODOS los placeholders :nombre del SQL
        preg_match_all('/:([a-zA-Z_][a-zA-Z0-9_]*)/', $sql, $matches);
        $sqlPlaceholders = array_values(array_unique($matches[1] ?? []));

        // Construir mapa de definiciones guardadas
        $definitions = is_array($report->sql_parameters) ? $report->sql_parameters : [];
        $defMap = [];
        foreach ($definitions as $def) {
            $name = isset($def['name']) ? ltrim((string) $def['name'], ':') : null;
            if ($name) {
                $defMap[$name] = $def;
            }
        }

        // Función para inferir tipo
        $inferType = function ($name, $value) {
            if ($value === null || $value === '') return 'text';
            $dateNames = ['desde', 'hasta', 'fecha', 'date', 'inicio', 'fin', 'fecha_desde', 'fecha_hasta'];
            if (in_array(strtolower($name), $dateNames)) return 'date';
            if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}/', $value)) return 'date';
            if (is_string($value) && preg_match('/^\d{2}\/\d{2}\/\d{4}/', $value)) return 'date';
            if (is_numeric($value)) return 'number';
            return 'text';
        };

        // Construir bindings para cada placeholder
        $bindings = [];
        $missing = [];

        foreach ($sqlPlaceholders as $phName) {
            $def = $defMap[$phName] ?? null;
            $type = $def['type'] ?? null;
            $required = $def ? (bool) ($def['required'] ?? false) : false;
            $default = $def['default_value'] ?? null;

            $hasInput = array_key_exists($phName, $normalizedInput);
            $value = $hasInput ? $normalizedInput[$phName] : $default;

            if (!$type) {
                $type = $inferType($phName, $value);
            }

            if ($required && ($value === null || $value === '')) {
                $missing[] = $phName;
                continue;
            }

            if ($value !== null && $value !== '') {
                switch ($type) {
                    case 'number':
                        if (is_numeric($value)) {
                            $value = strpos((string)$value, '.') !== false ? (float)$value : (int)$value;
                        }
                        break;
                    case 'boolean':
                        $value = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                        break;
                    case 'date':
                        $value = $this->parseDateParameter($value);
                        break;
                    default:
                        $value = (string) $value;
                        break;
                }
            }

            $bindings[$phName] = $value;
        }

        if (!empty($missing)) {
            return ['success' => false, 'errors' => ['Faltan parámetros requeridos: ' . implode(', ', $missing)]];
        }

        return ['success' => true, 'sql' => $sql, 'bindings' => $bindings];
    }

    private function executeSqlReport(Report $report, array $inputParameters, int $limit, int $offset): array
    {
        $prepared = $this->prepareSqlReport($report, $inputParameters);
        if (!$prepared['success']) {
            return ['success' => false, 'errors' => $prepared['errors'], 'data' => [], 'columns' => []];
        }

        $sql = $prepared['sql'];
        $bindings = $prepared['bindings'];

        // Agregar LIMIT/OFFSET de forma segura
        $sqlWithLimit = $sql;
        $limit = max(0, (int) $limit);
        $offset = max(0, (int) $offset);
        if ($limit > 0 && !preg_match('/\bLIMIT\b/i', $sqlWithLimit)) {
            $sqlWithLimit .= ' LIMIT ' . $limit;
        }
        if ($offset > 0 && !preg_match('/\bOFFSET\b/i', $sqlWithLimit)) {
            $sqlWithLimit .= ' OFFSET ' . $offset;
        }

        try {
            \Log::info('Ejecutando SQL de reporte', [
                'report_id' => $report->id,
                'bindings' => $bindings,
            ]);

            $rows = DB::select($sqlWithLimit, $bindings);
            $arrayRows = array_map(function ($row) {
                return (array) $row;
            }, $rows);
            $columns = !empty($arrayRows) ? array_keys($arrayRows[0]) : [];

            return [
                'success' => true,
                'errors' => [],
                'data' => $arrayRows,
                'columns' => $columns,
                'total' => count($arrayRows),
            ];
        } catch (\Throwable $e) {
            \Log::error('Error ejecutando SQL de reporte', [
                'report_id' => $report->id,
                'sql' => $sqlWithLimit,
                'bindings' => $bindings,
                'error' => $e->getMessage(),
            ]);

            $errorMsg = $e->getMessage();
            $errorMsg = preg_replace('/\(SQL:.*\)$/s', '', $errorMsg);
            $errorMsg = trim($errorMsg);

            return [
                'success' => false,
                'errors' => ['Error SQL: ' . $errorMsg],
                'data' => [],
                'columns' => [],
            ];
        }
    }

    /**
     * Parsear un valor de fecha en múltiples formatos comunes.
     */
    private function parseDateParameter($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        // Ya en formato Y-m-d
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }
        // ISO 8601 (viene de md-datepicker / JSON Date)
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}T/', $value)) {
            try {
                return \Carbon\Carbon::parse($value)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }
        // dd/mm/yyyy o dd-mm-yyyy
        if (is_string($value) && preg_match('/^(\d{2})[\/\-](\d{2})[\/\-](\d{4})$/', $value, $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }
        // yyyy (solo año, para parámetros como :anio)
        if (is_string($value) && preg_match('/^\d{4}$/', $value)) {
            return $value; // devolver como string, no como fecha
        }
        // Intentar Carbon como último recurso
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    }

    // Crear un nuevo reporte
    public function store(Request $request)
    {
        // Normalizar modulo_id antes de validar
        $request->merge(['modulo_id' => intval(trim($request->modulo_id))]);

        // Determinar el tipo de reporte y usar validación correspondiente
        $isSql = $request->boolean('is_sql');
        
        if ($isSql) {
            return $this->storeSqlReport($request);
        } else {
            return $this->storeVisualReport($request);
        }
    }

    // Método para guardar reporte SQL
    private function storeSqlReport(Request $request)
    {
        // Crear un nuevo request solo con los campos que necesitamos
        $filteredRequest = new \Illuminate\Http\Request();
        $filteredRequest->merge([
            'name' => $request->input('name'),
            'modulo_id' => $request->input('modulo_id'),
            'custom_sql' => $request->input('custom_sql'),
            'sql_description' => $request->input('sql_description'),
            'sql_parameters' => $request->input('sql_parameters'),
            'is_sql' => $request->input('is_sql')
        ]);
        
        $data = $this->validate($filteredRequest, [
            'name' => 'required|string|max:255',
            'modulo_id' => 'required|exists:modulos,id',
            'custom_sql' => 'required|string|max:65535',
            'sql_description' => 'nullable|string|max:1000',
            'sql_parameters' => 'nullable|array',
            'sql_parameters.*.name' => 'required|string|max:100',
            'sql_parameters.*.type' => 'required|string|in:text,number,date,boolean',
            'sql_parameters.*.required' => 'nullable|boolean',
            'sql_parameters.*.description' => 'nullable|string|max:255',
            'sql_parameters.*.value' => 'nullable|string|max:255',
            'is_sql' => 'required|boolean|in:1',
        ]);

        // Validaciones adicionales para SQL
        $sql = $data['custom_sql'];
        $sqlUpper = strtoupper(trim($sql));
        
        if (!str_starts_with($sqlUpper, 'SELECT')) {
            return back()->withErrors(['custom_sql' => 'Solo se permiten consultas SELECT.'])->withInput();
        }
        
        // Validación más precisa de palabras peligrosas
        $dangerousKeywords = ['DROP', 'DELETE', 'UPDATE', 'INSERT', 'CREATE', 'ALTER', 'TRUNCATE'];
        foreach ($dangerousKeywords as $keyword) {
            // Buscar la palabra como comando SQL completo, no como parte de otra palabra
            $pattern = '/\b' . preg_quote($keyword, '/') . '\b/i';
            if (preg_match($pattern, $sql)) {
                return back()->withErrors(['custom_sql' => 'La consulta SQL contiene comandos no permitidos.'])->withInput();
            }
        }

        // Limpiar campos del generador visual
        $data['main_table'] = null;
        $data['selected_columns'] = [];
        $data['selected_joins'] = [];
        $data['default_filters'] = [];
        $data['default_sort_by'] = [];

        // Procesar parámetros SQL si existen
        if (isset($data['sql_parameters'])) {
            $processedParams = [];
            foreach ($data['sql_parameters'] as $param) {
                if (isset($param['name']) && isset($param['type'])) {
                    $processedParams[] = [
                        'name' => $param['name'],
                        'type' => $param['type'],
                        'required' => isset($param['required']) && $param['required'],
                        'description' => $param['description'] ?? '',
                        'default_value' => $param['value'] ?? null
                    ];
                }
            }
            $data['sql_parameters'] = $processedParams;
        } else {
            $data['sql_parameters'] = null;
        }

        $data['created_by'] = auth()->id();
        $data['is_active'] = true;
        $report = Report::create($data);

        return redirect()->route('admin.reportes.index')->with('success', 'Reporte SQL guardado correctamente.');
    }

    // Método para guardar reporte visual
    private function storeVisualReport(Request $request)
    {
        // Crear un nuevo request solo con los campos que necesitamos
        $filteredRequest = new \Illuminate\Http\Request();
        $filteredRequest->merge([
            'name' => $request->input('name'),
            'modulo_id' => $request->input('modulo_id'),
            'main_table' => $request->input('main_table'),
            'selected_columns' => $request->input('selected_columns'),
            'selected_joins' => $request->input('selected_joins'),
            'default_filters' => $request->input('default_filters'),
            'default_sort_by' => $request->input('default_sort_by'),
            'custom_sql' => $request->input('custom_sql'),
            'is_sql' => $request->input('is_sql')
        ]);
        
        $data = $this->validate($filteredRequest, [
            'name' => 'required|string|max:255',
            'modulo_id' => 'required|exists:modulos,id',
            'main_table' => 'required|string|max:255',
            'selected_columns' => 'required|string',
            'selected_joins' => 'nullable|string',
            'default_filters' => 'nullable|string',
            'default_sort_by' => 'nullable|string',
            'custom_sql' => 'nullable|string|max:65535',
            'is_sql' => 'required|boolean|in:0',
        ]);

        // Validar que selected_columns sea un JSON válido y contenga al menos un elemento
        $selectedColumns = $data['selected_columns'];
        $columns = json_decode($selectedColumns, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['selected_columns' => 'El formato de campos seleccionados no es válido.'])->withInput();
        }
        if (empty($columns)) {
            return back()->withErrors(['selected_columns' => 'Debe seleccionar al menos un campo para el reporte.'])->withInput();
        }

        // Procesar campos JSON
        $data['selected_columns'] = $columns;
        $data['selected_joins'] = json_decode($request->input('selected_joins', '[]'), true) ?: [];
        $data['default_filters'] = json_decode($request->input('default_filters', '[]'), true) ?: [];
        $data['default_sort_by'] = json_decode($request->input('default_sort_by', '[]'), true) ?: [];

        // Limpiar campos SQL que no se usan en reportes visuales
        $data['sql_description'] = null;
        $data['sql_parameters'] = null;

        $data['created_by'] = auth()->id();
        $data['is_active'] = true;
        $report = Report::create($data);

        return redirect()->route('admin.reportes.index')->with('success', 'Reporte visual guardado correctamente.');
    }

    // Actualizar un reporte existente
    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        // Normalizar modulo_id antes de validar (quita espacios y fuerza a int)
        if ($request->has('modulo_id')) {
            $request->merge(['modulo_id' => intval(trim($request->modulo_id))]);
        }
        
        // Crear un nuevo request solo con los campos que necesitamos
        $filteredRequest = new \Illuminate\Http\Request();
        $filteredRequest->merge([
            'name' => $request->input('name'),
            'modulo_id' => $request->input('modulo_id'),
            'is_sql' => $request->input('is_sql'),
            'main_table' => $request->input('main_table'),
            'custom_sql' => $request->input('custom_sql'),
            'sql_description' => $request->input('sql_description'),
            'sql_parameters' => $request->input('sql_parameters'),
            'selected_columns' => $request->input('selected_columns'),
            'selected_joins' => $request->input('selected_joins'),
            'default_filters' => $request->input('default_filters'),
            'default_sort_by' => $request->input('default_sort_by')
        ]);
        
        $data = $this->validate($filteredRequest, [
            'name' => 'required|string|max:255',
            'modulo_id' => 'required|exists:modulos,id',
            'is_sql' => 'required|boolean',
            'main_table' => 'required_if:is_sql,0|nullable|string',
            'custom_sql' => 'required_if:is_sql,1|nullable|string',
            'sql_description' => 'nullable|string',
            'sql_parameters' => 'nullable|array',
            'selected_columns' => 'required_if:is_sql,0|nullable|string', // JSON string
            'selected_joins' => 'nullable|string', // JSON string
            'default_filters' => 'nullable|string', // JSON string
            'default_sort_by' => 'nullable|string', // JSON string
        ]);
        $selected_columns = json_decode($request->input('selected_columns', '[]'), true);
        if (!is_array($selected_columns)) {
            $selected_columns = [];
        }
        $data['selected_columns'] = $selected_columns;

        $selected_joins = json_decode($request->input('selected_joins', '[]'), true);
        if (!is_array($selected_joins)) {
            $selected_joins = [];
        }
        $data['joins'] = $selected_joins;

        $default_filters = json_decode($request->input('default_filters', '[]'), true);
        if (!is_array($default_filters)) {
            $default_filters = [];
        }
        $data['default_filters'] = $default_filters;

        $default_sort_by = json_decode($request->input('default_sort_by', '[]'), true);
        if (!is_array($default_sort_by)) {
            $default_sort_by = [];
        }
        $data['default_sort_by'] = $default_sort_by;

        // Procesar campos según el tipo de reporte
        if ($data['is_sql']) {
            // Para reportes SQL, limpiar campos del generador visual
            $data['main_table'] = null;
            $data['selected_columns'] = [];
            $data['joins'] = [];
            $data['default_filters'] = [];
            $data['default_sort_by'] = [];
        } else {
            // Para reportes visuales, procesar campos JSON
            $selected_columns = json_decode($request->input('selected_columns', '[]'), true);
            if (!is_array($selected_columns)) {
                $selected_columns = [];
            }
            $data['selected_columns'] = $selected_columns;

            $selected_joins = json_decode($request->input('selected_joins', '[]'), true);
            if (!is_array($selected_joins)) {
                $selected_joins = [];
            }
            $data['joins'] = $selected_joins;

            $default_filters = json_decode($request->input('default_filters', '[]'), true);
            if (!is_array($default_filters)) {
                $default_filters = [];
            }
            $data['default_filters'] = $default_filters;

            $default_sort_by = json_decode($request->input('default_sort_by', '[]'), true);
            if (!is_array($default_sort_by)) {
                $default_sort_by = [];
            }
            $data['default_sort_by'] = $default_sort_by;
        }

        // Procesar parámetros SQL si existen
        if ($data['is_sql'] && isset($data['sql_parameters'])) {
            $processedParams = [];
            foreach ($data['sql_parameters'] as $param) {
                if (isset($param['name']) && isset($param['type'])) {
                    $processedParams[] = [
                        'name' => $param['name'],
                        'type' => $param['type'],
                        'required' => isset($param['required']) && $param['required'],
                        'description' => $param['description'] ?? '',
                        'default_value' => $param['value'] ?? null
                    ];
                }
            }
            $data['sql_parameters'] = $processedParams;
        } else {
            $data['sql_parameters'] = null;
        }

        // Asegurar que los campos opcionales no sean null
        $data['sql_description'] = $data['sql_description'] ?? null;
        $data['custom_sql'] = $data['custom_sql'] ?? null;

        $data['updated_by'] = auth()->id();
        $report->update($data);
        return redirect()->route('admin.reportes.index')->with('success', 'Reporte actualizado correctamente.');
    }

    // Eliminar un reporte
    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();
        return redirect()->route('admin.reportes.index')->with('success', 'Reporte eliminado correctamente.');
    }

    // ========================
    // MÉTODOS PARA EL VIEWER (USUARIOS FINALES)
    // ========================

    /**
     * Muestra la interfaz de selección y visualización de reportes para usuarios finales
     */
    public function viewer(Request $request)
    {
        $user = auth()->user();
        
        // Obtener reportes activos filtrados por módulo del usuario (si aplica)
        $query = Report::where('is_active', true)->with('modulo');
        
        // Si el usuario tiene un módulo específico, filtrar reportes
        if ($user->modulo_id) {
            $query->where('modulo_id', $user->modulo_id);
        }
        
        // Filtro adicional por módulo desde request
        if ($request->has('modulo_id') && $request->modulo_id != '') {
            $query->where('modulo_id', $request->modulo_id);
        }
        
        $reportes = $query->orderBy('name')->get();
        $modulos = \App\Models\Modulo::orderBy('name')->get();
        
        return view('reportes.viewer', compact('reportes', 'modulos'));
    }

    /**
     * Ejecuta un reporte específico con filtros y paginación
     */
    public function run(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        // Verificar que el usuario tenga acceso al reporte
        $user = auth()->user();
        if ($user->modulo_id && $user->modulo_id !== $report->modulo_id) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para ejecutar este reporte.'
            ], 403);
        }
        
        $filters = $request->input('filters', []);
        $parameters = $request->input('parameters', []);
        if (is_string($filters)) {
            $decoded = json_decode($filters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $filters = $decoded;
            } else {
                $filters = [];
            }
        }
        if (is_string($parameters)) {
            $decoded = json_decode($parameters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $parameters = $decoded;
            } else {
                $parameters = [];
            }
        }
        if (is_string($filters)) {
            $decoded = json_decode($filters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $filters = $decoded;
            }
        }
        if (is_string($parameters)) {
            $decoded = json_decode($parameters, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $parameters = $decoded;
            }
        }
        $limit = $request->input('limit', 50);
        $offset = $request->input('offset', 0);
        
        $result = $this->reportService->execute($report, $filters, $parameters, $limit, $offset);
        
        return response()->json($result);
    }

    /**
     * Parsea y normaliza los parámetros de exportación del request.
     */
    private function parseExportParams(Request $request): array
    {
        $filters = $request->input('filters', []);
        $parameters = $request->input('parameters', []);
        if (is_string($filters)) {
            $decoded = json_decode($filters, true);
            $filters = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
        }
        if (is_string($parameters)) {
            $decoded = json_decode($parameters, true);
            $parameters = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
        }
        return [$filters, $parameters];
    }

    /**
     * Exporta el reporte a CSV (streaming, soporta cualquier tamaño de datos).
     * Este es el método recomendado para reportes grandes (500k+ filas).
     */
    public function exportCsv(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        $user = auth()->user();
        if ($user && $user->modulo_id && $user->modulo_id !== $report->modulo_id) {
            abort(403, 'No tienes permisos para exportar este reporte.');
        }

        [$filters, $parameters] = $this->parseExportParams($request);
        $filename = $this->sanitizeFilename($report->name) . '_' . date('Y-m-d_H-i-s') . '.csv';

        if ($report->is_sql) {
            $prepared = $this->prepareSqlReport($report, $parameters);
            if (!$prepared['success']) {
                abort(422, implode(', ', $prepared['errors']));
            }
            $sql = $prepared['sql'];
            $bindings = $prepared['bindings'];

            return response()->streamDownload(function () use ($sql, $bindings) {
                // Aumentar límites para exportaciones grandes
                @set_time_limit(0);
                @ini_set('memory_limit', '512M');

                $handle = fopen('php://output', 'w');
                // BOM UTF-8 para que Excel abra bien los acentos
                fwrite($handle, "\xEF\xBB\xBF");

                $pdo = DB::connection()->getPdo();
                $stmt = $pdo->prepare($sql);
                // Bind named parameters
                foreach ($bindings as $key => $value) {
                    $stmt->bindValue(':' . $key, $value);
                }
                $stmt->execute();

                $headerWritten = false;
                $resolvedHeaders = null;
                while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                    if (!$headerWritten) {
                        $resolvedHeaders = $this->resolveSqlCsvHeaders($sql, array_keys($row));
                        fputcsv($handle, $resolvedHeaders);
                        $headerWritten = true;
                    }
                    fputcsv($handle, array_values($row));
                }
                $stmt->closeCursor();
                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        // Reportes visuales: usar el servicio existente
        $result = $this->reportService->execute($report, $filters, [], 0, 0);
        $data = $result['data'] ?? [];
        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            $headerWritten = false;
            foreach ($data as $row) {
                $arr = is_array($row) ? $row : (array) $row;
                if (!$headerWritten) {
                    fputcsv($handle, array_keys($arr));
                    $headerWritten = true;
                }
                fputcsv($handle, array_values($arr));
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Exporta el reporte a Excel (.xlsx).
     * Para reportes muy grandes (>50k filas), se recomienda usar CSV.
     */
    public function exportExcel(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        $user = auth()->user();
        if ($user && $user->modulo_id && $user->modulo_id !== $report->modulo_id) {
            abort(403, 'No tienes permisos para exportar este reporte.');
        }

        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        [$filters, $parameters] = $this->parseExportParams($request);

        if ($report->is_sql) {
            $result = $this->executeSqlReport($report, $parameters, 100000, 0);
            if (!$result['success']) {
                abort(422, 'Error al generar el reporte: ' . implode(', ', $result['errors']));
            }
            $data = $result['data'];
        } else {
            $resultVisual = $this->reportService->execute($report, $filters, [], 100000, 0);
            if (!($resultVisual['success'] ?? true)) {
                abort(422, 'Error al generar el reporte: ' . implode(', ', $resultVisual['errors'] ?? []));
            }
            $data = $resultVisual['data'] ?? [];
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\DynamicReportExport($data, $report),
            $this->sanitizeFilename($report->name) . '_' . date('Y-m-d_H-i-s') . '.xlsx'
        );
    }

    /**
     * Exporta el reporte a PDF (limitado a 5000 filas para evitar problemas de memoria).
     */
    public function exportPdf(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        $user = auth()->user();
        if ($user && $user->modulo_id && $user->modulo_id !== $report->modulo_id) {
            abort(403, 'No tienes permisos para exportar este reporte.');
        }

        @set_time_limit(120);
        @ini_set('memory_limit', '512M');

        [$filters, $parameters] = $this->parseExportParams($request);
        $pdfLimit = 5000;

        if ($report->is_sql) {
            $result = $this->executeSqlReport($report, $parameters, $pdfLimit, 0);
        } else {
            $result = $this->reportService->execute($report, $filters, $parameters, $pdfLimit, 0);
        }

        if (!$result['success']) {
            abort(500, 'Error al generar el reporte: ' . implode(', ', $result['errors']));
        }

        $dataCollection = collect($result['data']);
        $data = $dataCollection->map(function($item) {
            return is_array($item) ? $item : (array) $item;
        });
        $columns = $result['columns'];
        if (is_array($columns) && !empty($columns)) {
            $first = reset($columns);
            if (!is_array($first)) {
                $columns = array_map(function ($col) {
                    return ['field' => (string) $col, 'title' => (string) $col];
                }, $columns);
            }
        } else {
            $columns = [];
        }

        $pdf = \PDF::loadView('reportes.pdf', compact('report', 'data', 'columns', 'filters'));

        return $pdf->download($this->sanitizeFilename($report->name) . '_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    private function resolveSqlCsvHeaders(string $sql, array $fallbackHeaders): array
    {
        $aliases = $this->extractSqlSelectAliases($sql);
        if (!empty($aliases) && count($aliases) === count($fallbackHeaders)) {
            return $aliases;
        }

        return array_map(function ($header) {
            return $this->normalizeSqlHeaderLabel((string) $header);
        }, $fallbackHeaders);
    }

    private function extractSqlSelectAliases(string $sql): array
    {
        $sql = trim($sql);
        $selectClause = $this->extractTopLevelSelectClause($sql);
        if ($selectClause === null || $selectClause === '') {
            return [];
        }

        $parts = $this->splitSqlSelectClause($selectClause);
        $aliases = [];

        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }

            if (preg_match('/\bas\s+("([^"]+)"|`([^`]+)`|\[([^\]]+)\]|([a-zA-Z_][a-zA-Z0-9_]*))\s*$/i', $part, $aliasMatch)) {
                $aliases[] = $this->normalizeSqlHeaderLabel($aliasMatch[2] ?: $aliasMatch[3] ?: $aliasMatch[4] ?: $aliasMatch[5]);
                continue;
            }

            if (preg_match('/(?:^|[\)\w"\]`])\s+("([^"]+)"|`([^`]+)`|\[([^\]]+)\]|([a-zA-Z_][a-zA-Z0-9_]*))\s*$/i', $part, $aliasMatch)) {
                $aliases[] = $this->normalizeSqlHeaderLabel($aliasMatch[2] ?: $aliasMatch[3] ?: $aliasMatch[4] ?: $aliasMatch[5]);
                continue;
            }

            $aliases[] = $this->normalizeSqlHeaderLabel($part);
        }

        return $aliases;
    }

    private function extractTopLevelSelectClause(string $sql): ?string
    {
        $length = strlen($sql);
        $depth = 0;
        $inSingleQuote = false;
        $inDoubleQuote = false;

        $start = null;

        for ($i = 0; $i < $length; $i++) {
            $char = $sql[$i];
            $next = $i + 1 < $length ? $sql[$i + 1] : null;

            if ($char === "'" && !$inDoubleQuote) {
                if ($inSingleQuote && $next === "'") {
                    $i++;
                    continue;
                }
                $inSingleQuote = !$inSingleQuote;
                continue;
            }

            if ($char === '"' && !$inSingleQuote) {
                if ($inDoubleQuote && $next === '"') {
                    $i++;
                    continue;
                }
                $inDoubleQuote = !$inDoubleQuote;
                continue;
            }

            if ($inSingleQuote || $inDoubleQuote) {
                continue;
            }

            if ($char === '(') {
                $depth++;
                continue;
            }

            if ($char === ')') {
                $depth = max(0, $depth - 1);
                continue;
            }

            if ($start === null && $depth === 0 && stripos(substr($sql, $i, 6), 'select') === 0) {
                $before = $i > 0 ? $sql[$i - 1] : ' ';
                $after = $i + 6 < $length ? $sql[$i + 6] : ' ';
                if (!preg_match('/[a-zA-Z0-9_]/', $before) && !preg_match('/[a-zA-Z0-9_]/', $after)) {
                    $start = $i + 6;
                    $i += 5;
                    continue;
                }
            }

            if ($start !== null && $depth === 0 && stripos(substr($sql, $i, 4), 'from') === 0) {
                $before = $i > 0 ? $sql[$i - 1] : ' ';
                $after = $i + 4 < $length ? $sql[$i + 4] : ' ';
                if (!preg_match('/[a-zA-Z0-9_]/', $before) && !preg_match('/[a-zA-Z0-9_]/', $after)) {
                    return trim(substr($sql, $start, $i - $start));
                }
            }
        }

        return null;
    }

    private function splitSqlSelectClause(string $selectClause): array
    {
        $parts = [];
        $buffer = '';
        $depth = 0;
        $length = strlen($selectClause);

        for ($i = 0; $i < $length; $i++) {
            $char = $selectClause[$i];

            if ($char === '(') {
                $depth++;
            } elseif ($char === ')') {
                $depth = max(0, $depth - 1);
            }

            if ($char === ',' && $depth === 0) {
                $parts[] = trim($buffer);
                $buffer = '';
                continue;
            }

            $buffer .= $char;
        }

        if (trim($buffer) !== '') {
            $parts[] = trim($buffer);
        }

        return $parts;
    }

    private function normalizeSqlHeaderLabel(string $label): string
    {
        $label = trim($label);
        $label = preg_replace('/^.*\./', '', $label);
        $label = trim($label, " \t\n\r\0\x0B\"`[]");

        return $label;
    }

    /**
     * Sanitiza el nombre del archivo para descarga
     */
    private function sanitizeFilename($filename)
    {
        return preg_replace('/[^A-Za-z0-9\-_]/', '_', $filename);
    }

    /**
     * Obtiene valores únicos de una columna para filtros dinámicos
     */
    public function getColumnValues(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $column = $request->input('column');
        $limit = $request->input('limit', 100);
        
        if (!$column) {
            return response()->json(['values' => []]);
        }
        
        try {
            // Construir query base del reporte
            $query = $this->reportService->buildQueryForValues($report, $column);
            
            // Obtener valores únicos limitados
            $values = $query
                ->whereNotNull($column)
                ->where($column, '!=', '')
                ->distinct()
                ->limit($limit)
                ->pluck($column)
                ->filter() // Remover valores vacíos
                ->sort()
                ->values();
            
            return response()->json([
                'values' => $values,
                'total' => $values->count(),
                'column' => $column
            ]);
            
        } catch (Exception $e) {
            \Log::error('Error obteniendo valores de columna', [
                'report_id' => $id,
                'column' => $column,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['values' => []], 500);
        }
    }

    /**
     * Obtiene información detallada de las columnas del reporte para filtros inteligentes
     */
    public function getColumnMetadata(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        try {
            $metadata = $this->reportService->getColumnMetadata($report->main_table);
            return response()->json($metadata);
            
        } catch (Exception $e) {
            \Log::error('Error obteniendo metadata de columnas', [
                'report_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['columns' => []], 500);
        }
    }

    /**
     * Obtener metadatos de una tabla específica
     */
    public function getTableMetadata(Request $request, $tableName)
    {
        try {
            $metadata = $this->reportService->getColumnMetadata($tableName);
            return response()->json([
                'success' => true,
                'metadata' => $metadata
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener operadores para un tipo de dato
     */
    public function getOperatorsForType(Request $request)
    {
        $type = $request->input('type', 'text');
        $operators = $this->reportService->getOperatorsForType($type);
        
        return response()->json([
            'success' => true,
            'operators' => $operators
        ]);
    }
}
