<?php

namespace App\Http\Controllers\Admin;

use App\Models\Catalog;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;


class CatalogController extends Controller
{
    protected $_table = "catalogs";
    protected $_module = "admin/catalogs";
    protected $_model = Catalog::class;
    protected $_title = "Catalagos";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            
            $paginate = Paginate::get( $this->_model, $request, $this->_table);
            
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));

    }

    public function create()
    {
        //abort_if(Gate::denies('act_of_compliance_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.catalogs.create');
    }

    public function store(Request $request)
    {
       
        $Catalog = Catalog::create($request->all());
        
        return redirect()->route('admin.catalogs.index');
    }

    public function show(Catalog $catalog)
    {
        //abort_if(Gate::denies('act_of_compliance_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');


        return view('admin.catalogs.show', compact('catalog'));
    }

    public function edit(Catalog $catalog)
    {
        //abort_if(Gate::denies('act_of_compliance_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('catalog'));
       
    }

    public function update(Request $request, Catalog $catalog)
    {
       
        $status = ($request->status == 'activo') ? 1 : 0;
        $request['status'] = $status; 
        
        $catalog->update($request->all());

        return redirect()->route('admin.catalogs.index');
    }

    public function destroy(Catalog $Catalog)
    {
        //abort_if(Gate::denies('act_of_compliance_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $Catalog->delete();

        return back();
    }
}
