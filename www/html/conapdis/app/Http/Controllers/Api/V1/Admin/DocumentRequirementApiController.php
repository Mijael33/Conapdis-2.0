<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentRequirementRequest;
use App\Http\Requests\UpdateDocumentRequirementRequest;
use App\Http\Resources\Admin\DocumentRequirementResource;
use App\Models\DocumentRequirement;
use App\Models\DocumentBussine;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentRequirementApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('document_requirement_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');   $docRequeriments =

        $busine_id = null; //(auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;

        $documentRequeriments = DocumentRequirement::where('is_active', 1)
            ->get()
            ->map(function ($doc) use ($busine_id) {

                return [
                    'id'            => $doc->id,
                    'title'         => $doc->title,
                    'description'   => $doc->description,
                    'is_required'   => $doc->is_required,
                    'visibility_in' => $doc->visibility_in,
                    'max_size'      => ((int)$doc->max_size_upload >= 100000) ? $doc->max_size_upload : "1000000",
                    'is_doc_upload' => '', //$doc->docBusine($busine_id),
                    'url'           => '', //( $doc->docBusine($busine_id) ) ? $doc->docBusineGet($busine_id)->file->original_url : '',
                    'status'        => '' //( $doc->docBusine($busine_id) ) ? $doc->docBusineGet($busine_id)->status : null
                ];
            });

        return response()->json([
            'errors'    => false,
            'success'   => true,
            'message'   => 'document_requeriments',
            'data'      => $documentRequeriments
        ], 200);
    }

    public function store(StoreDocumentRequirementRequest $request)
    {

        $documentRequirement = DocumentRequirement::create($request->all());

        return (new DocumentRequirementResource($documentRequirement))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(DocumentRequirement $documentRequirement)
    {
        abort_if(Gate::denies('document_requirement_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DocumentRequirementResource($documentRequirement);
    }

    public function update(UpdateDocumentRequirementRequest $request, DocumentRequirement $documentRequirement)
    {
        $documentRequirement->update($request->all());

        return (new DocumentRequirementResource($documentRequirement))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(DocumentRequirement $documentRequirement)
    {
        abort_if(Gate::denies('document_requirement_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $documentRequirement->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
