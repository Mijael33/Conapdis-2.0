<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyEconomicSectorRequest;
use App\Http\Requests\StoreEconomicSectorRequest;
use App\Http\Requests\UpdateEconomicSectorRequest;
use App\Models\EconomicSector;
use Gate;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EconomicSectorController extends Controller
{
    protected $_table = "tipos_sector_empresa";
    protected $_module = "admin/economic-sectors";
    protected $_model = EconomicSector::class;
    protected $_title = "Sectores Económicos";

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
        abort_if(Gate::denies('economic_sector_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.economic-sectors.create');
    }

    public function store(StoreEconomicSectorRequest $request)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $economicSector = EconomicSector::create($request->all());

        return redirect()->route('admin.economic-sectors.index');
    }

    public function edit(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.economic-sectors.edit', compact('economicSector'));
    }

    public function update(UpdateEconomicSectorRequest $request, EconomicSector $economicSector)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;
        
        $economicSector->update($request->all());

        return redirect()->route('admin.economic-sectors.index');
    }

    public function show(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.economic-sectors.show', compact('economicSector'));
    }

    public function destroy(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicSector->delete();

        return back();
    }

    public function massDestroy(MassDestroyEconomicSectorRequest $request)
    {
        EconomicSector::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
