<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOccupationTypeRequest;
use App\Http\Requests\UpdateOccupationTypeRequest;
use App\Http\Resources\Admin\OccupationTypeResource;
use App\Models\OccupationType;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OccupationTypesApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('occupation_type_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OccupationTypeResource(OccupationType::all());
    }

    public function store(StoreOccupationTypeRequest $request)
    {
        $occupationType = OccupationType::create($request->all());

        return (new OccupationTypeResource($occupationType))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(OccupationType $occupationType)
    {
        abort_if(Gate::denies('occupation_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new OccupationTypeResource($occupationType);
    }

    public function update(UpdateOccupationTypeRequest $request, OccupationType $occupationType)
    {
        $occupationType->update($request->all());

        return (new OccupationTypeResource($occupationType))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(OccupationType $occupationType)
    {
        abort_if(Gate::denies('occupation_type_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $occupationType->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
