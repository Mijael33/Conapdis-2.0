<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyEconomicActivyRequest;
use App\Http\Requests\StoreEconomicActivyRequest;
use App\Http\Requests\UpdateEconomicActivyRequest;
use App\Models\EconomicActivy;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EconomicActiviesController extends Controller
{
    protected $_table = "actividades_economicas";
    protected $_module = "admin/economic-activies";
    protected $_model = EconomicActivy::class;
    protected $_title = "Actividades Económicas";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, []);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('economic_activy_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.economic-activies.create');
    }

    public function store(StoreEconomicActivyRequest $request)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $economicActivy = EconomicActivy::create($request->all());

        return redirect()->route('admin.economic-activies.index');
    }

    public function edit(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.economic-activies.edit', compact('economicActivy'));
    }

    public function update(UpdateEconomicActivyRequest $request, EconomicActivy $economicActivy)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;
        
        $economicActivy->update($request->all());

        return redirect()->route('admin.economic-activies.index');
    }

    public function show(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.economic-activies.show', compact('economicActivy'));
    }

    public function destroy(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicActivy->delete();

        return back();
    }

    public function massDestroy(MassDestroyEconomicActivyRequest $request)
    {
        EconomicActivy::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
