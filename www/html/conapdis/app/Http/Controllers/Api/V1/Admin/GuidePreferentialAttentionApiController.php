<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuidePreferentialAttentionRequest;
use App\Http\Requests\UpdateGuidePreferentialAttentionRequest;
use App\Http\Resources\Admin\GuidePreferentialAttentionResource;
use App\Models\GuidePreferentialAttention;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuidePreferentialAttentionApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('guide_preferential_attention_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuidePreferentialAttentionResource(GuidePreferentialAttention::with(['guide_inspection'])->get());
    }

    public function store(StoreGuidePreferentialAttentionRequest $request)
    {
        $guidePreferentialAttention = GuidePreferentialAttention::create($request->all());

        return (new GuidePreferentialAttentionResource($guidePreferentialAttention))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(GuidePreferentialAttention $guidePreferentialAttention)
    {
        abort_if(Gate::denies('guide_preferential_attention_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new GuidePreferentialAttentionResource($guidePreferentialAttention->load(['guide_inspection']));
    }

    public function update(UpdateGuidePreferentialAttentionRequest $request, GuidePreferentialAttention $guidePreferentialAttention)
    {
        $guidePreferentialAttention->update($request->all());

        return (new GuidePreferentialAttentionResource($guidePreferentialAttention))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(GuidePreferentialAttention $guidePreferentialAttention)
    {
        abort_if(Gate::denies('guide_preferential_attention_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guidePreferentialAttention->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
