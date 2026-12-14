<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuideAccessibilityReqRequest;
use App\Http\Requests\UpdateGuideAccessibilityReqRequest;
use App\Http\Resources\Admin\GuideAccessibilityReqResource;
use App\Models\GuideAccessibilityReq;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuideAccessibilityReqApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('guide_accessibility_req_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuideAccessibilityReqResource(GuideAccessibilityReq::all());
    }

    public function store(StoreGuideAccessibilityReqRequest $request)
    {
        $guideAccessibilityReq = GuideAccessibilityReq::create($request->all());

        return (new GuideAccessibilityReqResource($guideAccessibilityReq))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(GuideAccessibilityReq $guideAccessibilityReq)
    {
        abort_if(Gate::denies('guide_accessibility_req_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuideAccessibilityReqResource($guideAccessibilityReq);
    }

    public function update(UpdateGuideAccessibilityReqRequest $request, GuideAccessibilityReq $guideAccessibilityReq)
    {
        $guideAccessibilityReq->update($request->all());

        return (new GuideAccessibilityReqResource($guideAccessibilityReq))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(GuideAccessibilityReq $guideAccessibilityReq)
    {
        abort_if(Gate::denies('guide_accessibility_req_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideAccessibilityReq->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
