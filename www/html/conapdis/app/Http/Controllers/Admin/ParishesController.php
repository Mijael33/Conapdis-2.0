<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Models\Parish;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Helpers\Paginate;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreParishRequest;
use App\Http\Requests\UpdateParishRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyParishRequest;
use App\Http\Resources\Admin\MunicipalityResource;

class ParishesController extends Controller
{
    protected $_table = "parroquias";
    protected $_module = "admin/parishes";
    protected $_model = Parish::class;
    protected $_title = "Listado Parroquias";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $paginate = Paginate::get($this->_model, $request, $this->_table, ['municipality']);
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }  

    public function create()
    {
        abort_if(Gate::denies('parish_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $municipalities = Municipality::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.parishes.create', compact('municipalities'));
    }

    public function store(StoreParishRequest $request)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $parish = Parish::create($request->all());

        return redirect()->route('admin.parishes.index');
    }

    public function edit(Parish $parish)
    {
        abort_if(Gate::denies('parish_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $municipalities = Municipality::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parish->load('municipality');

        return view('admin.parishes.edit', compact('municipalities', 'parish'));
    }

    public function update(UpdateParishRequest $request, Parish $parish)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $parish->update($request->all());

        return redirect()->route('admin.parishes.index');
    }

    public function show(Parish $parish)
    {
        abort_if(Gate::denies('parish_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parish->load('municipality');

        return view('admin.parishes.show', compact('parish'));
    }

    public function destroy(Parish $parish)
    {
        abort_if(Gate::denies('parish_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $parish->delete();

        return back();
    }

    public function massDestroy(MassDestroyParishRequest $request)
    {
        Parish::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getParishesForMunicipality($municipality_id = null)
    {
        $municipalities = Parish::where('municipio_id', $municipality_id)->orderBy('nombre', 'asc')->get();

        return response()->json(MunicipalityResource::collection($municipalities));
    }
}
