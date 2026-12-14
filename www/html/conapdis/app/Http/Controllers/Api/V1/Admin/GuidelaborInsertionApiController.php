<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuidelaborInsertionRequest;
use App\Http\Requests\UpdateGuidelaborInsertionRequest;
use App\Http\Resources\Admin\GuidelaborInsertionResource;
use App\Models\GuidelaborInsertion;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuidelaborInsertionApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('guidelabor_insertion_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuidelaborInsertionResource(GuidelaborInsertion::with(['guide_inspection'])->get());
    }

    public function store(StoreGuidelaborInsertionRequest $request)
    {
        $guidelaborInsertion = GuidelaborInsertion::create($request->all());

        return (new GuidelaborInsertionResource($guidelaborInsertion))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(GuidelaborInsertion $guidelaborInsertion)
    {
        abort_if(Gate::denies('guidelabor_insertion_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuidelaborInsertionResource($guidelaborInsertion->load(['guide_inspection']));
    }

    public function update(UpdateGuidelaborInsertionRequest $request, GuidelaborInsertion $guidelaborInsertion)
    {
        $guidelaborInsertion->update($request->all());

        return (new GuidelaborInsertionResource($guidelaborInsertion))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(GuidelaborInsertion $guidelaborInsertion)
    {
        abort_if(Gate::denies('guidelabor_insertion_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guidelaborInsertion->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
