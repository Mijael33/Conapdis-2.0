<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyPermissionRequest;
use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Models\Permission;
use App\Models\TableSetting;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionsController extends Controller
{

    protected $_table = "permissions";
    protected $_module = "admin/permissions";
    protected $_model = Permission::class;
    protected $_title = "Permisos del Sistema";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            // Filtro adicional: prefijo de módulo (aplica a 'title' ej: usuarios_)
            $where = null;
            $prefix = $request->get('module_prefix');
            if ($prefix) {
                $where = function ($q) use ($prefix) {
                    $q->where('title', 'like', $prefix.'%');
                };
            }

            $paginate = Paginate::get($this->_model, $request, $this->_table, [], $where);

            // Alinear con dataSrc:"data" del front
            return response()->json([
                'draw' => $paginate['draw'] ?? null,
                'recordsTotal' => $paginate['iTotalRecords'] ?? 0,
                'recordsFiltered' => $paginate['iTotalDisplayRecords'] ?? 0,
                'data' => $paginate['aaData'] ?? [],
            ]);
        }
    $modules = $this->moduleSuggestions();
    return view(strtolower($this->_module . "." . __FUNCTION__), compact('modules'));
    }

    public function create()
    {
        abort_if(Gate::denies('permission_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    $modules = $this->moduleSuggestions();
    return view('admin.permissions.create', compact('modules'));
    }

    public function store(StorePermissionRequest $request)
    {
    $data = $request->all();
    $data['guard_name'] = 'web';
    $permission = Permission::create($data);

        return redirect()->route('admin.permissions.index');
    }

    public function edit(Permission $permission)
    {
        abort_if(Gate::denies('permission_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    $modules = $this->moduleSuggestions();
    return view('admin.permissions.edit', compact('permission','modules'));
    }

    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
    $data = $request->all();
    $data['guard_name'] = 'web';
    $permission->update($data);

        return redirect()->route('admin.permissions.index');
    }

    public function show(Permission $permission)
    {
        abort_if(Gate::denies('permission_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.permissions.show', compact('permission'));
    }

    public function destroy(Permission $permission)
    {
        abort_if(Gate::denies('permission_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $permission->delete();

        return back();
    }

    public function massDestroy(MassDestroyPermissionRequest $request)
    {
        Permission::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function bulkStore(Request $request)
    {
        abort_if(Gate::denies('permission_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'module' => 'required|string|max:100',
            'actions' => 'required|array|min:1',
            // Permitir acciones personalizadas con formato slug (minúsculas, números, _)
            'actions.*' => ['string','max:50','regex:/^[a-z0-9_]+$/','distinct'],
        ]);

        $module = trim($request->input('module'));
        $actions = $request->input('actions', []);

        $humanMap = [
            'access' => 'Acceder',
            'show' => 'Ver',
            'create' => 'Crear',
            'edit' => 'Editar',
            'delete' => 'Eliminar',
            'report' => 'Reportes',
            'export' => 'Exportar',
            'approve' => 'Aprobar',
        ];

        $created = [];
        foreach ($actions as $action) {
            $actionSlug = self::slugify($action);
            // Etiqueta humana: mapa conocido o Title Case del texto original
            $actionHuman = $humanMap[$actionSlug] ?? mb_convert_case(str_replace('_',' ', (string)$action), MB_CASE_TITLE, 'UTF-8');
            $name = $module . ': ' . $actionHuman;
            $slug = self::slugify($module) . '_' . $actionSlug;

            $created[] = Permission::firstOrCreate(
                ['title' => $slug],
                [
                    'name' => $name,
                    'guard_name' => 'web',
                ]
            );
        }

        return response()->json([
            'ok' => true,
            'created' => collect($created)->pluck('id'),
        ]);
    }

    private static function slugify(string $str): string
    {
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $str);
        $slug = strtolower($slug);
        $slug = preg_replace('/[^a-z0-9_\s]/', '', $slug);
        $slug = preg_replace('/\s+/', '_', $slug);
        $slug = preg_replace('/_+/', '_', $slug);
        return trim($slug, '_');
    }

    private function moduleSuggestions(): array
    {
        // Tomar TODAS las tablas de table_settings (principales y secundarias)
        $tables = TableSetting::query()
            ->orderByDesc('es_principal')
            ->orderBy('nombre_tabla')
            ->get(['nombre_tabla','descripcion']);

        // Convertir a etiquetas legibles para humanos (usa descripcion si existe)
        $labels = $tables->map(function ($t) {
            $label = $t->descripcion;
            if (!$label || trim($label) === '') {
                // Title Case del nombre de tabla: reemplaza guiones bajos por espacios
                $label = str_replace('_', ' ', (string)$t->nombre_tabla);
                // Primera letra mayúscula de cada palabra
                $label = mb_convert_case($label, MB_CASE_TITLE, 'UTF-8');
            }
            return trim($label);
        })
        ->filter()
        ->unique()
        ->values()
        ->all();

        return $labels;
    }
}
