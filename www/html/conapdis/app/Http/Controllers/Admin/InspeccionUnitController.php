<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyInspeccionUnitRequest;
use App\Http\Requests\StoreInspeccionUnitRequest;
use App\Http\Requests\UpdateInspeccionUnitRequest;
use App\Models\Country;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use App\Models\InspeccionUnit;
use App\Models\Municipality;
use App\Models\State;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InspeccionUnitController extends Controller
{
    protected $_table = "inspeccion_units";
    protected $_module = "admin/inspeccion-units";
    protected $_model = InspeccionUnit::class;
    protected $_title = "Unidades de Inspección";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
    // Enforce access permission on listing
    abort_if(Gate::denies('inspeccion_unit_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (\request()->ajax()) {

            $inspeccionUnits = InspeccionUnit::with(['country', 'state', 'municipality'])->get();

            $paginate = Paginate::get($this->_model, $request, $this->_table, ['country', 'state', 'municipality']);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('inspeccion_unit_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        //$countries = Country::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::where('pais_id', 1)->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');


        return view('admin.inspeccion-units.create', compact('municipalities', 'states'));
    }

    public function store(StoreInspeccionUnitRequest $request)
    {
    // Enforce create permission on store
    abort_if(Gate::denies('inspeccion_unit_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request['country_id'] = 1;
        $inspeccionUnit = InspeccionUnit::create($request->all());

        return redirect()->route('admin.inspeccion-units.index');
    }

    public function edit(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::where('pais_id', 1)->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');


        $inspeccionUnit->load('country', 'state', 'municipality');

        return view('admin.inspeccion-units.edit', compact('countries', 'inspeccionUnit', 'municipalities', 'states'));
    }

    public function update(UpdateInspeccionUnitRequest $request, InspeccionUnit $inspeccionUnit)
    {
    // Enforce edit permission on update
    abort_if(Gate::denies('inspeccion_unit_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request['country_id'] = 1;
        $inspeccionUnit->update($request->all());

        return redirect()->route('admin.inspeccion-units.index');
    }

    public function show(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspeccionUnit->load('country', 'state', 'municipality');


        return view('admin.inspeccion-units.show', compact('inspeccionUnit'));
    }

    public function destroy(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspeccionUnit->delete();

        return back();
    }

    public function massDestroy(MassDestroyInspeccionUnitRequest $request)
    {
    // Enforce delete permission on mass destroy
    abort_if(Gate::denies('inspeccion_unit_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        InspeccionUnit::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
