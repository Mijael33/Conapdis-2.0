<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyInspeccionUnitRequest;
use App\Http\Requests\StoreInspeccionUnitRequest;
use App\Http\Requests\UpdateInspeccionUnitRequest;
use App\Models\Country;
use App\Models\InspeccionUnit;
use App\Models\Municipality;
use App\Models\State;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InspeccionUnitController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('inspeccion_unit_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspeccionUnits = InspeccionUnit::with(['country', 'state', 'municipality', 'user'])->get();

        return view('frontend.inspeccionUnits.index', compact('inspeccionUnits'));
    }

    public function create()
    {
        abort_if(Gate::denies('inspeccion_unit_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::pluck('short_code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $users = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('frontend.inspeccionUnits.create', compact('countries', 'municipalities', 'states', 'users'));
    }

    public function store(StoreInspeccionUnitRequest $request)
    {
        $inspeccionUnit = InspeccionUnit::create($request->all());

        return redirect()->route('frontend.inspeccion-units.index');
    }

    public function edit(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::pluck('short_code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $users = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspeccionUnit->load('country', 'state', 'municipality', 'user');

        return view('frontend.inspeccionUnits.edit', compact('countries', 'inspeccionUnit', 'municipalities', 'states', 'users'));
    }

    public function update(UpdateInspeccionUnitRequest $request, InspeccionUnit $inspeccionUnit)
    {
        $inspeccionUnit->update($request->all());

        return redirect()->route('frontend.inspeccion-units.index');
    }

    public function show(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspeccionUnit->load('country', 'state', 'municipality', 'user');

        return view('frontend.inspeccionUnits.show', compact('inspeccionUnit'));
    }

    public function destroy(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspeccionUnit->delete();

        return back();
    }

    public function massDestroy(MassDestroyInspeccionUnitRequest $request)
    {
        InspeccionUnit::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
