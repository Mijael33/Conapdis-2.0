<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuideWorkerRegistrationRequest;
use App\Http\Requests\UpdateGuideWorkerRegistrationRequest;
use App\Http\Resources\Admin\GuideWorkerRegistrationResource;
use App\Models\GuideWorkerRegistration;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuideWorkerRegistrationApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('guide_worker_registration_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuideWorkerRegistrationResource(GuideWorkerRegistration::with(['guide_inspection'])->get());
    }

    public function store(StoreGuideWorkerRegistrationRequest $request)
    {
        $guideWorkerRegistration = GuideWorkerRegistration::create($request->all());

        return (new GuideWorkerRegistrationResource($guideWorkerRegistration))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(GuideWorkerRegistration $guideWorkerRegistration)
    {
        abort_if(Gate::denies('guide_worker_registration_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuideWorkerRegistrationResource($guideWorkerRegistration->load(['guide_inspection']));
    }

    public function update(UpdateGuideWorkerRegistrationRequest $request, GuideWorkerRegistration $guideWorkerRegistration)
    {
        $guideWorkerRegistration->update($request->all());

        return (new GuideWorkerRegistrationResource($guideWorkerRegistration))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(GuideWorkerRegistration $guideWorkerRegistration)
    {
        abort_if(Gate::denies('guide_worker_registration_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideWorkerRegistration->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
