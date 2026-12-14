<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEconomicActivyRequest;
use App\Http\Requests\UpdateEconomicActivyRequest;
use App\Http\Resources\Admin\EconomicActivyResource;
use App\Models\EconomicActivy;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EconomicActiviesApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('economic_activy_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return EconomicActivyResource::collection(EconomicActivy::all());
    }

    public function store(StoreEconomicActivyRequest $request)
    {
        $economicActivy = EconomicActivy::create($request->all());

        return (new EconomicActivyResource($economicActivy))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new EconomicActivyResource($economicActivy);
    }

    public function update(UpdateEconomicActivyRequest $request, EconomicActivy $economicActivy)
    {
        $economicActivy->update($request->all());

        return (new EconomicActivyResource($economicActivy))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(EconomicActivy $economicActivy)
    {
        abort_if(Gate::denies('economic_activy_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $economicActivy->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
