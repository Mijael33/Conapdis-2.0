<?php

namespace App\Http\Controllers\Admin;

use App\Models\TableSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Helpers\Helpers;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TableSettingController extends Controller
{
    protected $_table = "table_settings";
    protected $_module = "admin/table-settings";
    protected $_model = TableSetting::class;


    protected $_title = "Table Setting";

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Mostrar formulario de alta masiva de tablas.
     */
    public function createBulk()
    {
        $tables = collect(DB::select('SHOW TABLES'))->map(function($item) {
            return array_values((array)$item)[0];
        });
        // Busca la vista en admin/table-settings/bulk_create, si no existe, usa table_settings/bulk_create
        if (view()->exists('admin.table-settings.bulk_create')) {
            return view('admin.table-settings.bulk_create', compact('tables'));
        } else {
            return view('table_settings.bulk_create', compact('tables'));
        }
    }

    /**
     * Guardar tablas seleccionadas masivamente.
     */
    public function bulkStore(Request $request)
    {
        $data = $request->input('tables', []);
        $toInsert = [];
        foreach ($data as $table => $fields) {
            if (!empty($fields['selected'])) {
                $toInsert[] = [
                    'nombre_tabla' => $table,
                    'es_principal' => !empty($fields['es_principal']),
                    'descripcion' => $fields['descripcion'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        if ($toInsert) {
            DB::table('table_settings')->insert($toInsert);
        }
        return redirect()->route('admin.table-settings.index')->with('success', 'Tablas agregadas correctamente');
    }

    public function index(Request $request)
    {
        $tipo = $request->input('tipo', 'todas');
        $query = $this->_model::query();
        
        if ($tipo === 'principal') {
            $query->where('es_principal', true);
        } elseif ($tipo === 'secundaria') {
            $query->where('es_principal', false);
        }
        
        $query->orderByDesc('es_principal')->orderBy('nombre_tabla');
        
        if ($request->ajax()) {
            try {
                $data = $query->get();
                return response()->json(['data' => $data]);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        
        return view('admin.table-settings.index');
    }

    /**
     * Listar TODAS las tablas configuradas (JSON) para consumo sencillo (reporteador/otros UIs).
     */
    public function listAll(Request $request)
    {
        $all = TableSetting::query()
            ->orderByDesc('es_principal')
            ->orderBy('nombre_tabla')
            ->get(['id','nombre_tabla','es_principal','descripcion']);

        $principales = $all->where('es_principal', true)->values();
        $secundarias = $all->where('es_principal', false)->values();

        return response()->json([
            'ok' => true,
            'all' => $all,
            'principales' => $principales,
            'secundarias' => $secundarias,
            // Atajos solo nombres
            'nombres' => $all->pluck('nombre_tabla')->values(),
            'principales_nombres' => $principales->pluck('nombre_tabla')->values(),
            'secundarias_nombres' => $secundarias->pluck('nombre_tabla')->values(),
        ]);
    }

   
    public function create()
    {
        // Redirige a la vista de alta masiva en vez de la vista create tradicional
        $tables = collect(DB::select('SHOW TABLES'))->map(function($item) {
            return array_values((array)$item)[0];
        });
        if (view()->exists('admin.table-settings.bulk_create')) {
            return view('admin.table-settings.bulk_create', compact('tables'));
        } else {
            return view('table_settings.bulk_create', compact('tables'));
        }
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(TableSetting::$rules);

        try {
            $tableSetting = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return response()->json(['mensaje' => 'Datos Guardados con Éxito','data' => $tableSetting,'success' => true]); 
    }

    
    public function show($id)
    {
        $tableSetting = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('tableSetting'));
    }

    
    public function edit($id)
    {
        $tableSetting = $this->_model::findOrFail($id);
        // Puedes crear una vista admin.table-settings.edit_bulk para edición masiva o usar la vista tradicional
        if (view()->exists('admin.table-settings.edit_bulk')) {
            return view('admin.table-settings.edit_bulk', compact('tableSetting'));
        } elseif (view()->exists('table_settings.edit_bulk')) {
            return view('table_settings.edit_bulk', compact('tableSetting'));
        } else {
            // Fallback a la vista tradicional
            $relatedData = $this->getRelatedData($tableSetting);
            return view(strtolower($this->_module . "." . __FUNCTION__), compact('tableSetting','relatedData'));
        }
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(TableSetting::$rules);

        try {
            $all = $request->all();
            $tableSetting = $this->_model::find($id)->fill($all);

            $tableSetting->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $tableSetting = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    protected function getRelatedData($model)
    {
        $relatedData = [];
        foreach ($model->getFillable() as $column) {
            if (Str::endsWith($column, '_id')) {
                $relationName = Str::before($column, '_id');
                $relatedModelClass = 'App\\Models\\' . Str::studly($relationName);
                if (class_exists($relatedModelClass)) {
                     $relatedData[Str::plural($relationName)] = $relatedModelClass::all();
                }
            }
        }
        return $relatedData;
    }

    /**
     * Formulario de edición masiva de tablas.
     */
    public function editBulk(Request $request)
    {
        $filter = $request->input('tipo', 'todas');
        $query = TableSetting::query();
        if ($filter === 'principal') {
            $query->where('es_principal', true);
        } elseif ($filter === 'secundaria') {
            $query->where('es_principal', false);
        }
        // Ordena primero las principales, luego secundarias, luego por nombre
        $tableSettings = $query->orderByDesc('es_principal')->orderBy('nombre_tabla')->get();
        return view('admin.table-settings.edit_bulk', compact('tableSettings', 'filter'));
    }
    
    
    /**
     * Guardar edición masiva de tablas.
     */
    public function bulkUpdate(Request $request)
    {
        $settings = $request->input('settings', []);
        foreach ($settings as $id => $fields) {
            $tableSetting = TableSetting::find($id);
            if ($tableSetting) {
                $tableSetting->es_principal = !empty($fields['es_principal']);
                $tableSetting->descripcion = $fields['descripcion'] ?? null;
                $tableSetting->save();
            }
        }
        return redirect()->route('admin.table-settings.edit-bulk')->with('success', 'Cambios guardados correctamente');
    }
}
