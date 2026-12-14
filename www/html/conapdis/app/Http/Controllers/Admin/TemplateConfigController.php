<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TableSetting;

class TemplateConfigController extends Controller
{
    // Pantalla principal: Selección de tabla principal y configuración
    public function index(Request $request)
    {
    // Usar Collection para que la vista pueda llamar ->count() sin error
    $reportes = collect();
        // Solo tablas principales
        $tablasPrincipales = TableSetting::where('es_principal', 1)->pluck('nombre_tabla')->toArray();
        $tablasSecundarias = TableSetting::where('es_principal', 0)->pluck('nombre_tabla')->toArray();

        // Obtener campos de todas las tablas principales y secundarias
        $todasTablas = array_merge($tablasPrincipales, $tablasSecundarias);
        $camposPorTabla = [];
        foreach ($todasTablas as $tabla) {
            try {
                $camposPorTabla[$tabla] = DB::getSchemaBuilder()->getColumnListing($tabla);
            } catch (\Exception $e) {
                $camposPorTabla[$tabla] = [];
            }
        }

        // Relaciones sugeridas: para cada tabla, detectar campos *_id y sugerir join
        $relaciones = [];
        foreach ($todasTablas as $tabla) {
            $relaciones[$tabla] = [];
            foreach ($camposPorTabla[$tabla] as $campo) {
                if (preg_match('/_id$/', $campo)) {
                    $relacionada = preg_replace('/_id$/', '', $campo);
                    // Buscar si existe una tabla con ese nombre (en plural o singular)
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

        // Listar todos los módulos para el select
        $modulos = \App\Models\Modulo::orderBy('name')->get();

        return view('admin.template-config.index', [
            'tablasPrincipales' => $tablasPrincipales,
            'camposPorTabla' => $camposPorTabla,
            'relaciones' => $relaciones,
            'modulos' => $modulos,
            'reportes' => $reportes,
        ]);
    }

    // Sugerir relaciones automáticas por coincidencia de campos
    private function suggestRelations($mainTable, $secondaryTables)
    {
        $mainColumns = DB::getSchemaBuilder()->getColumnListing($mainTable);
        $suggested = [];
        foreach ($secondaryTables as $secTable) {
            $secColumns = DB::getSchemaBuilder()->getColumnListing($secTable);
            // Buscar campos que coincidan (por ejemplo, id, id_xxx, xxx_id)
            foreach ($secColumns as $col) {
                if (in_array($col, $mainColumns) || preg_match('/^id_/', $col) || preg_match('/_id$/', $col)) {
                    $suggested[] = [
                        'secondary_table' => $secTable,
                        'column' => $col,
                        'type' => 'posible',
                    ];
                }
            }
        }
        return $suggested;
    }
}
