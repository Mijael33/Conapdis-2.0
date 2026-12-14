<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyExpedientRequest;
use App\Http\Requests\StoreExpedientRequest;
use App\Http\Requests\UpdateExpedientRequest;
use App\Models\Busine;
use App\Models\Expedient;
use App\Models\State;
use Gate;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class ExpedientController extends Controller
{
    protected $_table = "expedients";
    protected $_module = "admin/expedients";
    protected $_model = Expedient::class;
    protected $_title = "Listado de Expedientes";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, ['busine', 'state']);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('expedient_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.expedients.create', compact('busines', 'states'));
    }

    public function store(StoreExpedientRequest $request)
    {

        $expedient = Expedient::create($request->all());

        return redirect()->route('admin.expedients.index');
    }

    public function edit(Expedient $expedient)
    {
        abort_if(Gate::denies('expedient_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $expedient->load('busine', 'state');

        return view('admin.expedients.edit', compact('busines', 'expedient', 'states'));
    }

    public function update(UpdateExpedientRequest $request, Expedient $expedient)
    {

        $expedient->update($request->all());

        return redirect()->route('admin.expedients.index');
    }

    public function show(Expedient $expedient)
    {
        abort_if(Gate::denies('expedient_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expedient->load('busine', 'state');

        return view('admin.expedients.show', compact('expedient'));
    }

    public function destroy(Expedient $expedient)
    {
        abort_if(Gate::denies('expedient_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expedient->delete();

        return back();
    }

    public function massDestroy(MassDestroyExpedientRequest $request)
    {
        $expedients = Expedient::find(request('ids'));

        foreach ($expedients as $expedient) {
            $expedient->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
