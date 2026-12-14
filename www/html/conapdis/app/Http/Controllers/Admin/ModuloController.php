<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Models\Modulo;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;


class ModuloController extends Controller
{

    protected $_table = "modulos";
    protected $_module = "admin/modulos";
    protected $_model = Modulo::class;
    protected $_title = "Modúlos del Sistema";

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
        //abort_if(Gate::denies('modulo_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.modulos.create');
    }

    public function store(Request $request)
    {
        $request['slug'] = Str::of(trim(strtolower($request->name)))->slug("_")->__toString();
        $modulo = Modulo::create($request->all());

        return redirect()->route('admin.modulos.index');
    }

    public function edit(Modulo $modulo)
    {
        //abort_if(Gate::denies('modulo_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.modulos.edit', compact('modulo'));
    }

    public function update(Request $request, Modulo $modulo)
    {
        $request['slug'] = Str::of(trim(strtolower($request->name)))->slug("_")->__toString();
        $modulo->update($request->all());

        return redirect()->route('admin.modulos.index');
    }

    public function show(Modulo $modulo)
    {
        abort_if(Gate::denies('modulo_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.modulos.show', compact('modulo'));
    }

    public function destroy(Modulo $modulo)
    {
        //abort_if(Gate::denies('modulo_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $modulo->delete();

        return back();
    }

    public function massDestroy(Request $request)
    {
        Modulo::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
