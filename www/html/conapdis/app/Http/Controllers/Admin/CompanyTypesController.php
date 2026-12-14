<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyCompanyTypeRequest;
use App\Http\Requests\StoreCompanyTypeRequest;
use App\Http\Requests\UpdateCompanyTypeRequest;
use App\Models\CompanyType;
use Gate;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyTypesController extends Controller
{
    protected $_table = "tipos_empresas";
    protected $_module = "admin/company-types";
    protected $_model = CompanyType::class;
    protected $_title = "Tipos de Compañia";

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
        abort_if(Gate::denies('company_type_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-types.create');
    }

    public function store(StoreCompanyTypeRequest $request)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;
        
        $companyType = CompanyType::create($request->all());

        return redirect()->route('admin.company-types.index');
    }

    public function edit(CompanyType $companyType)
    {
        abort_if(Gate::denies('company_type_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-types.edit', compact('companyType'));
    }

    public function update(UpdateCompanyTypeRequest $request, CompanyType $companyType)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $companyType->update($request->all());

        return redirect()->route('admin.company-types.index');
    }

    public function show(CompanyType $companyType)
    {
        abort_if(Gate::denies('company_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-types.show', compact('companyType'));
    }

    public function destroy(CompanyType $companyType)
    {
        abort_if(Gate::denies('company_type_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $companyType->delete();

        return back();
    }

    public function massDestroy(MassDestroyCompanyTypeRequest $request)
    {
        CompanyType::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
