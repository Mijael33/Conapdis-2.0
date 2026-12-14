<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Models\Busine;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Models\DocumentBussine;
use App\Models\DocumentRequirement;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreDocumentBussineRequest;
use App\Http\Requests\UpdateDocumentBussineRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Http\Requests\MassDestroyDocumentBussineRequest;

class DocumentBussineController extends Controller
{
    use MediaUploadingTrait;

    protected $_table = "document_bussines";
    protected $_module = "admin/document-bussines";
    protected $_model = DocumentBussine::class;
    protected $_title = "Documentos de Empresas";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            // Verificar si el usuario es un inspector
            if(Utilities::userIsRole('inspector')){
                // Para inspectores, filtrar por empresas asignadas
                $paginate = Paginate::get(
                    $this->_model, 
                    $request, 
                    $this->_table, 
                    ['document_requirement', 'busine'],
                    function ($query) {
                        // Obtener los IDs de las empresas asignadas al inspector
                        $busineIds = Utilities::busineForInspectorAsigned();
                        return $query->whereIn('bussine_id', $busineIds);
                    }
                );
            } else {
                // Para otros roles, mostrar todos los registros
                $paginate = Paginate::get(
                    $this->_model, 
                    $request, 
                    $this->_table, 
                    ['document_requirement', 'busine']
                );
            }
            
            // Modificar los datos para incluir la URL del archivo
            if (isset($paginate['aaData'])) {
                foreach ($paginate['aaData'] as $key => $item) {
                    $documentBussine = DocumentBussine::find($item->id);
                    if ($documentBussine && $documentBussine->getMedia('file')->count() > 0) {
                        $media = $documentBussine->getMedia('file')->first();
                        $paginate['aaData'][$key]->file = [
                            'original_url' => $media->getUrl()
                        ];
                    } else {
                        $paginate['aaData'][$key]->file = null;
                    }
                }
            }
            
            return response()->json($paginate);
        }

        return view(strtolower($this->_module . "." . __FUNCTION__));
    }
    
    /* public function index(Request $request)
    {
        abort_if(Gate::denies('document_bussine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {

            if(Utilities::userIsRole('inspector')){
                $query = DocumentBussine::with(['document_requirement', 'busine'])->whereIn('bussine_id', Utilities::busineForInspectorAsigned() )->select(sprintf('%s.*', (new DocumentBussine())->table));
            }else{
                $query = DocumentBussine::with(['document_requirement', 'busine'])->select(sprintf('%s.*', (new DocumentBussine())->table));
            }
            
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate = 'document_bussine_show';
                $editGate = 'document_bussine_edit';
                $deleteGate = 'document_bussine_delete';
                $crudRoutePart = 'document-bussines';

                return view('partials.datatablesActions', compact(
                'viewGate',
                'editGate',
                'deleteGate',
                'crudRoutePart',
                'row'
            ));
            });

            $table->editColumn('id', function ($row) {
                return $row->id ? $row->id : '';
            });
            $table->editColumn('status', function ($row) {
                
                return $row->status ? DocumentBussine::APPROVED_SELECT[$row->status] : '';
            });

            $table->addColumn('document_requirement_title', function ($row) {
                
                return $row->document_requirement ? $row->document_requirement->title : '';
            });

            $table->addColumn('busine_company_name', function ($row) {
                return $row->busine ? $row->busine->nombre : '';
            });

            $table->editColumn('file', function ($row) {
                return $row->file ? '<a href="' . $row->file->getUrl() . '" target="_blank">' . trans('global.downloadFile') . '</a>' : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'document_requirement', 'busine', 'file']);

            return $table->make(true);
        }

        return view('admin.document-bussines.index');
    } */

    public function create()
    {
        abort_if(Gate::denies('document_bussine_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $document_requirements = DocumentRequirement::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $busines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.document-bussines.create', compact('busines', 'document_requirements'));
    }

    public function store(StoreDocumentBussineRequest $request)
    {
        $documentBussine = DocumentBussine::create($request->all());

        if ($request->input('file', false)) {
            $documentBussine->addMedia(storage_path('storage/upload_documents/' . basename($request->input('file'))))->toMediaCollection('file');
        }

        return redirect()->route('admin.document-bussines.index');
    }

    public function edit(DocumentBussine $documentBussine)
    {
        abort_if(Gate::denies('document_bussine_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $document_requirements = DocumentRequirement::pluck('title', 'id')->prepend(trans('global.pleaseSelect'), '');

        $busines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $documentBussine->load('document_requirement', 'busine');

        return view('admin.document-bussines.edit', compact('busines', 'documentBussine', 'document_requirements'));
    }

    public function update(UpdateDocumentBussineRequest $request, DocumentBussine $documentBussine)
    {
        $documentBussine->update($request->all());

        if ($request->input('file', false)) {
            if (!$documentBussine->file || $request->input('file') !== $documentBussine->file->file_name) {
                if ($documentBussine->file) {
                    $documentBussine->file->delete();
                }
                $documentBussine->addMedia(storage_path('storage/upload_documents/' . basename($request->input('file'))))->toMediaCollection('file');

            }
        } elseif ($documentBussine->file) {
            $documentBussine->file->delete();
        }

        return redirect()->route('admin.document-bussines.index');
    }

    public function show(DocumentBussine $documentBussine)
    {
        abort_if(Gate::denies('document_bussine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $documentBussine->load('document_requirement', 'busine');

        return view('admin.document-bussines.show', compact('documentBussine'));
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

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('document_bussine_create') && Gate::denies('document_bussine_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new DocumentBussine();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }

}
