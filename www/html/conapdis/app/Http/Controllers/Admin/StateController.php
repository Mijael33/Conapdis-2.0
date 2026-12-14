<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Helpers\Paginate;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStateRequest;
use App\Http\Requests\UpdateStateRequest;
use App\Http\Resources\Admin\StateResource;
use App\Http\Requests\MassDestroyStateRequest;
use Symfony\Component\HttpFoundation\Response;

class StateController extends Controller
{
    protected $_table = "estados";
    protected $_module = "admin/states";
    protected $_model = State::class;
    protected $_title = "Listado Estados";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $paginate = Paginate::get($this->_model, $request, $this->_table, ['country']);
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('state_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.states.create', compact('countries'));
    }

    public function store(StoreStateRequest $request)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $state = State::create($request->all());

        return redirect()->route('admin.states.index');
    }

    public function edit(State $state)
    {
        abort_if(Gate::denies('state_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $state = new StateResource($state->load('country'));

        return view('admin.states.edit', compact('countries', 'state'));
    }

    public function update(UpdateStateRequest $request, State $state)
    {
        $request['created_by'] = Auth()->user()->first_name;
        $request['updated_by'] = Auth()->user()->first_name;

        $state->update($request->all());

        return redirect()->route('admin.states.index');
    }

    public function show(State $state)
    {
        abort_if(Gate::denies('state_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');


        $state = new StateResource($state->load('country'));

        return view('admin.states.show', compact('state'));
    }

    public function destroy(State $state)
    {
        abort_if(Gate::denies('state_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $state->delete();

        return back();
    }

    public function massDestroy(MassDestroyStateRequest $request)
    {
        State::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
