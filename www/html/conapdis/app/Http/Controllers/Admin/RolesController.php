<?php

namespace App\Http\Controllers\Admin;

use Gate;
use Str;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\Paginate;
use App\Models\Modulo;
use Symfony\Component\HttpFoundation\Response;

class RolesController extends Controller
{

    /*  protected $_table = "roles";
    protected $_module = "admin/roles";
    protected $_model = Role::class;
    protected $_title = "Roles del Sistema";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $model = $this->_model::with('permissions');

            $paginate = Paginate::get($model, $request, $this->_table, []);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    } */

    public function index()
    {
        abort_if(Gate::denies('role_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');


        $roles = Role::with('permissions')->get();

        $rolesModulos = Role::whereNotIn('slug', ['super_admin', 'presidenta', 'director'])
                    ->with('permissions')
                    ->get();

        $premissions = Permission::orderBy('name', 'asc')->get();

         $modulos = Modulo::all();
        
        //dd($premissions);

        return view('admin.roles.index_old', compact('roles', 'premissions','rolesModulos','modulos'));
    }

    public function create()
    {
       // abort_if(Gate::denies('role_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $permissions = Permission::pluck('title', 'id');

        $rolesModulos = Role::whereNotIn('slug', ['super_admin', 'presidenta', 'director'])
                    ->with('permissions')
                    ->get();

        $modulos = Modulo::all();

        return view('admin.roles.create', compact('permissions','rolesModulos','modulos'));
    }

    public function store(Request $request)
    {   //COMENTADO MIENTRAS SE RESUELVE LO DEL SLUG EN LAS VALIDACIONES DE CODIGO
        //$request['slug'] = Str::of(trim(strtolower($request->title)))->slug("_")->__toString();
        //$request['name'] = $request['slug'];
        // Si el rol es de tipo super/admin sin restricción de módulo, no exigir modulo_id
        $slug = $request->input('slug');
        $exempt = ['super_admin','presidenta','director'];
        if ($slug && in_array($slug, $exempt, true)) {
            $request->merge(['modulo_id' => null]);
        }
        $role = Role::create($request->all());

        $role->permissions()->sync($request->input('permissions', []));

        return redirect()->route('admin.roles.index');
    }

    public function edit(Role $role)
    {
        abort_if(Gate::denies('role_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $permissions = Permission::pluck('title', 'id');

        $role->load('permissions');

        return view('admin.roles.edit', compact('permissions', 'role'));
    }

    public function update(Request $request, Role $role)
    {
        //COMENTADO MIENTRAS SE RESUELVE LO DEL SLUG EN LAS VALIDACIONES DE CODIGO
        //$request['slug'] = Str::of(trim(strtolower($request->title)))->slug("_")->__toString();
        //$request['name'] = $request['slug'];
        // Para roles exentos (super_admin, presidenta, director), limpiar modulo_id
        $exempt = ['super_admin','presidenta','director'];
        $slug = $role->slug ?: $request->input('slug');
        if ($slug && in_array($slug, $exempt, true)) {
            $request->merge(['modulo_id' => null]);
        }
        $role->update($request->all());
        $role->permissions()->sync($request->input('permissions', []));

        return redirect()->route('admin.roles.index');
    }

    public function show(Role $role)
    {
        abort_if(Gate::denies('role_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $role->load('permissions');

        return view('admin.roles.show', compact('role'));
    }

    public function destroy(Role $role)
    {
        abort_if(Gate::denies('role_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $role->delete();

        return back();
    }

    public function massDestroy(MassDestroyRoleRequest $request)
    {
        Role::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
