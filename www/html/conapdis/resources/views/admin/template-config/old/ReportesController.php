<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportesController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    // Formulario de creación
    public function create()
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
        return view('admin.template-config.create', [
            'modulos' => $modulos,
            'tablasPrincipales' => $tablasPrincipales,
            'camposPorTabla' => $camposPorTabla,
            'relaciones' => $relaciones,
        ]);
    }

    // Formulario de edición
    public function edit($id)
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
    public function show($id)
    {
        $report = Report::with(['columnasIndexadas', 'modulo'])->findOrFail($id);
        return new \App\Http\Resources\ReportResource($report);
    }

    // Ejecutar un reporte dinámico
    public function execute(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $filters = $request->input('filters', []);
        $result = $this->reportService->execute($report, $filters);
        return response()->json($result);
    }

    // Crear un nuevo reporte
    public function store(Request $request)
    {
        // Normalizar modulo_id antes de validar (quita espacios y fuerza a int)
        $request->merge(['modulo_id' => intval(trim($request->modulo_id))]);

        // Validar los datos principales
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'main_table' => 'required|string',
            'modulo_id' => 'required|exists:modulos,id',
            'selected_columns' => 'required|string', // JSON string
            'selected_joins' => 'nullable|string', // JSON string
            'default_filters' => 'nullable|string', // JSON string
            'default_sort_by' => 'nullable|string', // JSON string
        ]);

        // Decodificar el JSON de columnas seleccionadas
        $selected_columns = json_decode($request->input('selected_columns', '[]'), true);
        if (!is_array($selected_columns)) {
            $selected_columns = [];
        }
        $data['selected_columns'] = $selected_columns;

        // Decodificar el JSON de joins seleccionados
        $selected_joins = json_decode($request->input('selected_joins', '[]'), true);
        if (!is_array($selected_joins)) {
            $selected_joins = [];
        }
        $data['joins'] = $selected_joins;

        // Decodificar filtros y orden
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

        $data['created_by'] = auth()->id();
        $data['is_active'] = true;
        $report = Report::create($data);

        return redirect()->route('admin.reportes.index')->with('success', 'Reporte guardado correctamente.');
    }

    // Actualizar un reporte existente
    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        // Normalizar modulo_id antes de validar (quita espacios y fuerza a int)
        if ($request->has('modulo_id')) {
            $request->merge(['modulo_id' => intval(trim($request->modulo_id))]);
        }
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'main_table' => 'required|string',
            'modulo_id' => 'required|exists:modulos,id',
            'selected_columns' => 'required|string', // JSON string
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
        $limit = $request->input('limit', 50);
        $offset = $request->input('offset', 0);
        
        $result = $this->reportService->execute($report, $filters, $limit, $offset);
        
        return response()->json($result);
    }

    /**
     * Exporta el reporte a Excel
     */
    public function exportExcel(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        // Verificar permisos
        $user = auth()->user();
        if ($user->modulo_id && $user->modulo_id !== $report->modulo_id) {
            abort(403, 'No tienes permisos para exportar este reporte.');
        }
        
        $filters = $request->input('filters', []);
        $data = $this->reportService->exportData($report, $filters);
        
        // Usar Laravel Excel para generar el archivo
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\DynamicReportExport($data, $report),
            $this->sanitizeFilename($report->name) . '_' . date('Y-m-d_H-i-s') . '.xlsx'
        );
    }

    /**
     * Exporta el reporte a PDF
     */
    public function exportPdf(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        // Verificar permisos
        $user = auth()->user();
        if ($user->modulo_id && $user->modulo_id !== $report->modulo_id) {
            abort(403, 'No tienes permisos para exportar este reporte.');
        }
        
        $filters = $request->input('filters', []);
        $result = $this->reportService->execute($report, $filters, 1000, 0); // Límite alto para PDF
        
        if (!$result['success']) {
            abort(500, 'Error al generar el reporte: ' . implode(', ', $result['errors']));
        }
        
        // Convertir colección de objetos stdClass a arrays para la vista
        $data = $result['data']->map(function($item) {
            return (array) $item;
        });
        $columns = $result['columns'];
        
        $pdf = \PDF::loadView('reportes.pdf', compact('report', 'data', 'columns', 'filters'));
        
        return $pdf->download($this->sanitizeFilename($report->name) . '_' . date('Y-m-d_H-i-s') . '.pdf');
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
            $metadata = $this->reportService->getColumnMetadata($report);
            return response()->json($metadata);
            
        } catch (Exception $e) {
            \Log::error('Error obteniendo metadata de columnas', [
                'report_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['columns' => []], 500);
        }
    }
}
