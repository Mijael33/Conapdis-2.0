<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Models\State;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Helpers\Paginate;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreMunicipalityRequest;
use App\Http\Requests\UpdateMunicipalityRequest;
use App\Http\Resources\Admin\MunicipalityResource;
use App\Http\Requests\MassDestroyMunicipalityRequest;

class MunicipalityController extends Controller
{
    protected $_table = "municipios";
    protected $_module = "admin/municipalities";
    protected $_model = Municipality::class;
    protected $_title = "Listado Municipios";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $paginate = Paginate::get($this->_model, $request, $this->_table, ['state']);
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('municipality_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $states = State::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.municipalities.create', compact('states'));
    }

    public function store(StoreMunicipalityRequest $request)
    {

        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;
       
        $municipality = Municipality::create($request->all());

        return redirect()->route('admin.municipalities.index');
    }

    public function edit(Municipality $municipality)
    {
        abort_if(Gate::denies('municipality_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $states = State::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipality = new MunicipalityResource($municipality->load('state'));

        return view('admin.municipalities.edit', compact('municipality', 'states'));
    }

    public function update(UpdateMunicipalityRequest $request, Municipality $municipality)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $municipality->update($request->all());

        return redirect()->route('admin.municipalities.index');
    }

    public function show(Municipality $municipality)
    {
        
        abort_if(Gate::denies('municipality_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $municipality = new MunicipalityResource($municipality->load('state'));
                      //MunicipalityResource::collection( ); 
        return view('admin.municipalities.show', compact('municipality'));
    }

    public function destroy(Municipality $municipality)
    {
        abort_if(Gate::denies('municipality_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $municipality->delete();

        return back();
    }

    public function massDestroy(MassDestroyMunicipalityRequest $request)
    {
        Municipality::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getMunicipalitiesForState($state_id = null)
    {
        $municipalities = Municipality::where('estado_id', $state_id)->orderBy('nombre', 'asc')->get();
        
        return response()->json(MunicipalityResource::collection($municipalities));
    }
}
