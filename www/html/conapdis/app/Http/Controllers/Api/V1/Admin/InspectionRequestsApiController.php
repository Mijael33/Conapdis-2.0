<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInspectionRequestRequest;
use App\Http\Requests\UpdateInspectionRequestRequest;
use App\Http\Resources\Admin\InspectionRequestResource;
use App\Models\InspectionRequest;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InspectionRequestsApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('inspection_request_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;
        
        return InspectionRequestResource::collection(InspectionRequest::with(['country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine','expedient'])->where('bussine_id', $busine_id)->get());
    }

    public function store(StoreInspectionRequestRequest $request)
    {
        $inspectionRequest = InspectionRequest::create($request->all());

        return (new InspectionRequestResource($inspectionRequest))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(InspectionRequest $inspectionRequest)
    {
        //abort_if(Gate::denies('inspection_request_show'), Response::HTTP_FORBIDDEN, '403 Forbidden'); 
        return new InspectionRequestResource($inspectionRequest->load(['country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine','expedient']));
    }

    public function update(UpdateInspectionRequestRequest $request, InspectionRequest $inspectionRequest)
    {
        $inspectionRequest->update($request->all());

        return (new InspectionRequestResource($inspectionRequest))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(InspectionRequest $inspectionRequest)
    {
        abort_if(Gate::denies('inspection_request_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspectionRequest->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
