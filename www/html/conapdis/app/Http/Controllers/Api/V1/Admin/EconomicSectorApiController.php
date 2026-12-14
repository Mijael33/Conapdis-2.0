<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEconomicSectorRequest;
use App\Http\Requests\UpdateEconomicSectorRequest;
use App\Http\Resources\Admin\EconomicSectorResource;
use App\Models\EconomicSector;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EconomicSectorApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('economic_sector_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return EconomicSectorResource::collection(EconomicSector::all());
    }

    public function store(StoreEconomicSectorRequest $request)
    {
        $economicSector = EconomicSector::create($request->all());

        return (new EconomicSectorResource($economicSector))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new EconomicSectorResource($economicSector);
    }

    public function update(UpdateEconomicSectorRequest $request, EconomicSector $economicSector)
    {
        $economicSector->update($request->all());

        return (new EconomicSectorResource($economicSector))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(EconomicSector $economicSector)
    {
        abort_if(Gate::denies('economic_sector_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicSector->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
