<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyInspectionRequestRequest;
use App\Http\Requests\StoreInspectionRequestRequest;
use App\Http\Requests\UpdateInspectionRequestRequest;
use App\Models\Busine;
use App\Models\Country;
use App\Models\InspeccionUnit;
use App\Models\InspectionRequest;
use App\Models\Municipality;
use App\Models\Parish;
use App\Models\State;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InspectionRequestsController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('inspection_request_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspectionRequests = InspectionRequest::with(['country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine'])->get();

        return view('frontend.inspectionRequests.index', compact('inspectionRequests'));
    }

    public function create()
    {
        abort_if(Gate::denies('inspection_request_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::pluck('short_code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspection_units = InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $bussines = Busine::pluck('company_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('frontend.inspectionRequests.create', compact('bussines', 'countries', 'inspection_units', 'municipalities', 'parishes', 'states'));
    }

    public function store(StoreInspectionRequestRequest $request)
    {
        $inspectionRequest = InspectionRequest::create($request->all());

        return redirect()->route('frontend.inspection-requests.index');
    }

    public function edit(InspectionRequest $inspectionRequest)
    {
        abort_if(Gate::denies('inspection_request_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::pluck('short_code', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspection_units = InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $bussines = Busine::pluck('company_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspectionRequest->load('country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine');

        return view('frontend.inspectionRequests.edit', compact('bussines', 'countries', 'inspectionRequest', 'inspection_units', 'municipalities', 'parishes', 'states'));
    }

    public function update(UpdateInspectionRequestRequest $request, InspectionRequest $inspectionRequest)
    {
        $inspectionRequest->update($request->all());

        return redirect()->route('frontend.inspection-requests.index');
    }

    public function show(InspectionRequest $inspectionRequest)
    {
        abort_if(Gate::denies('inspection_request_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspectionRequest->load('country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine');

        return view('frontend.inspectionRequests.show', compact('inspectionRequest'));
    }

    public function destroy(InspectionRequest $inspectionRequest)
    {
        abort_if(Gate::denies('inspection_request_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspectionRequest->delete();

        return back();
    }

    public function massDestroy(MassDestroyInspectionRequestRequest $request)
    {
        InspectionRequest::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
