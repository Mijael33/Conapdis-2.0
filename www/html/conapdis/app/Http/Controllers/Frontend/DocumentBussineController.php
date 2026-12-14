<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyDocumentBussineRequest;
use App\Http\Requests\StoreDocumentBussineRequest;
use App\Http\Requests\UpdateDocumentBussineRequest;
use App\Models\DocumentBussine;
use App\Models\DocumentRequirement;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentBussineController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('document_bussine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $documentBussines = DocumentBussine::with(['document_requirement'])->get();

        return view('frontend.documentBussines.index', compact('documentBussines'));
    }

    public function create()
    {
        abort_if(Gate::denies('document_bussine_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $document_requirements = DocumentRequirement::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('frontend.documentBussines.create', compact('document_requirements'));
    }

    public function store(StoreDocumentBussineRequest $request)
    {
        $documentBussine = DocumentBussine::create($request->all());

        return redirect()->route('frontend.document-bussines.index');
    }

    public function edit(DocumentBussine $documentBussine)
    {
        abort_if(Gate::denies('document_bussine_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $document_requirements = DocumentRequirement::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $documentBussine->load('document_requirement');

        return view('frontend.documentBussines.edit', compact('documentBussine', 'document_requirements'));
    }

    public function update(UpdateDocumentBussineRequest $request, DocumentBussine $documentBussine)
    {
        $documentBussine->update($request->all());

        return redirect()->route('frontend.document-bussines.index');
    }

    public function show(DocumentBussine $documentBussine)
    {
        abort_if(Gate::denies('document_bussine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $documentBussine->load('document_requirement');

        return view('frontend.documentBussines.show', compact('documentBussine'));
    }

    public function destroy(DocumentBussine $documentBussine)
    {
        abort_if(Gate::denies('document_bussine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $documentBussine->delete();

        return back();
    }

    public function massDestroy(MassDestroyDocumentBussineRequest $request)
    {
        DocumentBussine::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
