<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInspeccionUnitRequest;
use App\Http\Requests\UpdateInspeccionUnitRequest;
use App\Http\Resources\Admin\InspeccionUnitResource;
use App\Models\InspeccionUnit;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InspeccionUnitApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('inspeccion_unit_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InspeccionUnitResource(InspeccionUnit::with(['country', 'state', 'municipality'])->get());
    }

    public function store(StoreInspeccionUnitRequest $request)
    {
        $inspeccionUnit = InspeccionUnit::create($request->all());

        return (new InspeccionUnitResource($inspeccionUnit))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new InspeccionUnitResource($inspeccionUnit->load(['country', 'state', 'municipality']));
    }

    public function update(UpdateInspeccionUnitRequest $request, InspeccionUnit $inspeccionUnit)
    {
        $inspeccionUnit->update($request->all());

        return (new InspeccionUnitResource($inspeccionUnit))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(InspeccionUnit $inspeccionUnit)
    {
        abort_if(Gate::denies('inspeccion_unit_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspeccionUnit->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
