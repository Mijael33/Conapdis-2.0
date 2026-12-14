<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpedientRequest;
use App\Http\Requests\UpdateExpedientRequest;
use App\Http\Resources\Admin\ExpedientResource;
use App\Models\Expedient;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExpedientApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('expedient_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ExpedientResource(Expedient::with(['busine', 'state'])->get());
    }

    public function store(StoreExpedientRequest $request)
    {
        $expedient = Expedient::create($request->all());

        return (new ExpedientResource($expedient))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Expedient $expedient)
    {
        abort_if(Gate::denies('expedient_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ExpedientResource($expedient->load(['busine', 'state']));
    }

    public function update(UpdateExpedientRequest $request, Expedient $expedient)
    {
        $expedient->update($request->all());

        return (new ExpedientResource($expedient))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Expedient $expedient)
    {
        abort_if(Gate::denies('expedient_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expedient->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
