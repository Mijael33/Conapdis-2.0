<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyDocumentRequirementRequest;
use App\Http\Requests\StoreDocumentRequirementRequest;
use App\Http\Requests\UpdateDocumentRequirementRequest;
use App\Models\DocumentRequirement;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentRequirementController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('document_requirement_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $documentRequirements = DocumentRequirement::all();

        return view('frontend.documentRequirements.index', compact('documentRequirements'));
    }

    public function create()
    {
        abort_if(Gate::denies('document_requirement_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.documentRequirements.create');
    }

    public function store(StoreDocumentRequirementRequest $request)
    {
        $documentRequirement = DocumentRequirement::create($request->all());

        return redirect()->route('frontend.document-requirements.index');
    }

    public function edit(DocumentRequirement $documentRequirement)
    {
        abort_if(Gate::denies('document_requirement_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.documentRequirements.edit', compact('documentRequirement'));
    }

    public function update(UpdateDocumentRequirementRequest $request, DocumentRequirement $documentRequirement)
    {
        $documentRequirement->update($request->all());

        return redirect()->route('frontend.document-requirements.index');
    }

    public function show(DocumentRequirement $documentRequirement)
    {
        abort_if(Gate::denies('document_requirement_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('frontend.documentRequirements.show', compact('documentRequirement'));
    }

    public function destroy(DocumentRequirement $documentRequirement)
    {
        abort_if(Gate::denies('document_requirement_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $documentRequirement->delete();

        return back();
    }

    public function massDestroy(MassDestroyDocumentRequirementRequest $request)
    {
        DocumentRequirement::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
