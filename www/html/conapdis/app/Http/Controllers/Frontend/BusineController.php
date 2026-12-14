<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyBusineRequest;
use App\Http\Requests\StoreBusineRequest;
use App\Http\Requests\UpdateBusineRequest;
use App\Models\Busine;
use App\Models\CompanyType;
use App\Models\Country;
use App\Models\EconomicActivy;
use App\Models\EconomicSector;
use App\Models\Municipality;
use App\Models\Parish;
use App\Models\State;
use App\Models\UserType;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BusineController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('busine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busines = Busine::with(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe'])->get();

        return view('frontend.busines.index', compact('busines'));
    }

    public function create()
    {
        abort_if(Gate::denies('busine_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user_types = UserType::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $company_types = CompanyType::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_activities = EconomicActivy::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_sectors = EconomicSector::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $countries = Country::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('frontend.busines.create', compact('company_types', 'countries', 'economic_activities', 'economic_sectors', 'municipalities', 'parishes', 'states', 'user_types'));
    }

    public function store(StoreBusineRequest $request)
    {
        $busine = Busine::create($request->all());

        return redirect()->route('frontend.busines.index');
    }

    public function edit(Busine $busine)
    {
        abort_if(Gate::denies('busine_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user_types = UserType::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $company_types = CompanyType::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_activities = EconomicActivy::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_sectors = EconomicSector::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $countries = Country::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $busine->load('user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe');

        return view('frontend.busines.edit', compact('busine', 'company_types', 'countries', 'economic_activities', 'economic_sectors', 'municipalities', 'parishes', 'states', 'user_types'));
    }

    public function update(UpdateBusineRequest $request, Busine $busine)
    {
        $busine->update($request->all());

        return redirect()->route('frontend.busines.index');
    }

    public function show(Busine $busine)
    {
        abort_if(Gate::denies('busine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busine->load('user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe');

        return view('frontend.busines.show', compact('busine'));
    }

    public function destroy(Busine $busine)
    {
        abort_if(Gate::denies('busine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busine->delete();

        return back();
    }

    public function massDestroy(MassDestroyBusineRequest $request)
    {
        Busine::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
