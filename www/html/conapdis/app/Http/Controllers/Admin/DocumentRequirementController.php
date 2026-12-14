<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyDocumentRequirementRequest;
use App\Http\Requests\StoreDocumentRequirementRequest;
use App\Http\Requests\UpdateDocumentRequirementRequest;
use App\Models\DocumentRequirement;
use Gate;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentRequirementController extends Controller
{
    protected $_table = "document_requirements";
    protected $_module = "admin/document-requirements";
    protected $_model = DocumentRequirement::class;
    protected $_title = "Documentos Requeridos";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, []);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('document_requirement_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.document-requirements.create');
    }

    public function store(StoreDocumentRequirementRequest $request)
    {
        $max_size = $request->max_size_upload;
        switch ($request->max_size_upload) {
            case (1):
                $max_size = '1000000';
                break;
            case (2):
                $max_size = '2000000';
                break;
            case (3):
                $max_size = '3000000';
                break;
            case (4):
                $max_size = '4000000';
                break;
            case (5):
                $max_size = '5000000';
                break;
            case (6):
                $max_size = '6000000';
                break;
            case (7):
                $max_size = '7000000';
                break;
            case (8):
                $max_size = '8000000';
                break;
            case (9):
                $max_size = '9000000';
                break;
            case (10):
                $max_size = '10000000';
                break;
        }

        // $documentRequirement = DocumentRequirement::create($request->all());
        $documentRequirement = new DocumentRequirement();
        $documentRequirement->title            = $request->title;
        $documentRequirement->description      = $request->description;
        $documentRequirement->is_required      = $request->is_required;
        $documentRequirement->is_active        = $request->is_active;
        $documentRequirement->visibility_in    = $request->visibility_in;
        $documentRequirement->max_size_upload  = $max_size;
        $documentRequirement->save();

        return redirect()->route('admin.document-requirements.index');
    }

    public function edit(DocumentRequirement $documentRequirement)
    {
        $max_size = $documentRequirement->max_size_upload;
        switch ($documentRequirement->max_size_upload) {
            case ('1000000'):
                $max_size = 1;
                break;
            case ('2000000'):
                $max_size = 2;
                break;
            case ('3000000'):
                $max_size = 3;
                break;
            case ('4000000'):
                $max_size = 4;
                break;
            case ('5000000'):
                $max_size = 5;
                break;
            case ('6000000'):
                $max_size = 6;
                break;
            case ('7000000'):
                $max_size = 7;
                break;
            case ('8000000'):
                $max_size = 8;
                break;
            case ('9000000'):
                $max_size = 9;
                break;
            case ('10000000'):
                $max_size = 10;
                break;
        }
        $documentRequirement->max_size_upload = $max_size;
        //dd($documentRequirement);
        // return  $documentRequirement;
        //abort_if(Gate::denies('document_requirement_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.document-requirements.edit', compact('documentRequirement'));
    }

    public function update(UpdateDocumentRequirementRequest $request, DocumentRequirement $documentRequirement)
    {
        $max_size = '';
        switch ($request->max_size_upload) {
            case (1):
                $max_size = '1000000';
                break;
            case (2):
                $max_size = '2000000';
                break;
            case (3):
                $max_size = '3000000';
                break;
            case (4):
                $max_size = '4000000';
                break;
            case (5):
                $max_size = '5000000';
                break;
            case (6):
                $max_size = '6000000';
                break;
            case (7):
                $max_size = '7000000';
                break;
            case (8):
                $max_size = '8000000';
                break;
            case (9):
                $max_size = '9000000';
                break;
            case (10):
                $max_size = '10000000';
                break;
        }
        $request['max_size_upload'] = $max_size;
        $documentRequirement->update($request->all());

        return redirect()->route('admin.document-requirements.index');
    }

    public function show(DocumentRequirement $documentRequirement)
    {

        //abort_if(Gate::denies('document_requirement_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.document-requirements.show', compact('documentRequirement'));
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
