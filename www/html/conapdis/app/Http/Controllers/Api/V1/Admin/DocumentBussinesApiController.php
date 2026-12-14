<?php

namespace App\Http\Controllers\Api\V1\Admin;

use PDF;
use Gate;
use random;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\InspeccionUnit;
use App\Models\DocumentBussine;
use App\Models\InspectionRequest;

use App\Models\DocumentRequirement;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Http\Resources\Admin\BusineResource;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreDocumentBussineRequest;
use App\Notifications\DataChangeEmailNotification;
use App\Http\Requests\UpdateDocumentBussineRequest;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Resources\Admin\DocumentBussineResource;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Medium;
use Illuminate\Support\Facades\DB;

class DocumentBussinesApiController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        //abort_if(Gate::denies('document_bussine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;

        return new DocumentBussineResource(DocumentBussine::with(['document_requirement'])->where('bussine_id', $busine_id)->get());
    }

    public function store(StoreDocumentBussineRequest $request)
    {
        $documentBussine = DocumentBussine::create($request->all());

        if ($request->input('file', false)) {
            $documentBussine->addMedia(storage_path('storage/upload_documents/' . basename($request->input('file'))))->toMediaCollection('file');
        }

        return (new DocumentBussineResource($documentBussine))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(DocumentBussine $documentBussine)
    {
        abort_if(Gate::denies('document_bussine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new DocumentBussineResource($documentBussine->load(['document_requirement']));
    }

    public function update(UpdateDocumentBussineRequest $request, DocumentBussine $documentBussine)
    {
        // Método original de actualización general (no tocar para acciones de aprobar/denegar)
        $documentBussine->update($request->all());

        if ($request->input('file', false)) {
            if (!$documentBussine->file || $request->input('file') !== $documentBussine->file->file_name) {
                if ($documentBussine->file) {
                    $documentBussine->file->delete();
                }
                $documentBussine->addMedia(storage_path('tmp/uploads/' . basename($request->input('file'))))->toMediaCollection('file');
            }
        } elseif ($documentBussine->file) {
            $documentBussine->file->delete();
        }

        return (new DocumentBussineResource($documentBussine))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    // NUEVAS ACCIONES: aprobar/denegar sin modificar el método update
    public function approve(Request $request, $id)
    {
        $documentBussine = DocumentBussine::findOrFail($id);
        $documentBussine->status = 'approved';
        // Al aprobar limpiamos cualquier motivo previo
        $documentBussine->refused_reason = null;
        $documentBussine->save();

        return (new DocumentBussineResource($documentBussine))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function reject(Request $request, $id)
    {
        $documentBussine = DocumentBussine::findOrFail($id);
        $reason = $request->input('reason', $request->input('refused_reason'));
        $documentBussine->status = 'refused';
        $documentBussine->refused_reason = $reason;
        $documentBussine->save();

        return (new DocumentBussineResource($documentBussine))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(DocumentBussine $documentBussine)
    {
        $documentBussine = DocumentBussine::find($id);

        if (!$documentBussine) {
            return response()->json(['message' => 'Document not found'], Response::HTTP_NOT_FOUND);
        }


        // We'll remove all DocumentBussine records that match the same bussine and requirement
        $toDelete = DocumentBussine::where('bussine_id', $documentBussine->bussine_id)
            ->where('document_requirement_id', $documentBussine->document_requirement_id)
            ->get();

        DB::transaction(function () use ($toDelete) {
            foreach ($toDelete as $doc) {
                // Delete associated media records (Spatie Media) for this model
                $medias = Media::where('model_id', $doc->id)
                    ->where('model_type', DocumentBussine::class)
                    ->get();

                foreach ($medias as $media) {
                    // Attempt to delete the physical file in storage/upload_documents if present
                    $possiblePath = storage_path('storage/upload_documents/' . $media->file_name);
                    if (file_exists($possiblePath)) {
                        @unlink($possiblePath);
                    }

                    // Also try a legacy path if used elsewhere
                    $possiblePath2 = storage_path('upload_documents/' . $media->file_name);
                    if (file_exists($possiblePath2)) {
                        @unlink($possiblePath2);
                    }

                    // Finally remove the media DB record (and any files managed by Spatie)
                    $media->delete();
                }

                // Remove the DocumentBussine record
                $doc->delete();
            }
        });

        return response(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Delete a DocumentBussine by numeric id (defensive route handler).
     */
    public function destroyById($id)
    {
        // El $id que llega corresponde al nombre de la carpeta en storage
        $folderName = $id;

        // Paths candidatos para la carpeta a eliminar
        $candidatePaths = [
            storage_path('app/public/upload_documents/' . $folderName),
            storage_path('upload_documents/' . $folderName),
            storage_path('storage/upload_documents/' . $folderName),
            storage_path('app/public/' . $folderName),
        ];

        foreach ($candidatePaths as $path) {
            try {
                if (File::exists($path)) {
                    File::deleteDirectory($path);
                }
            } catch (\Exception $e) {
                // continuar con las demás rutas
            }
        }

        // Eliminar filas en la tabla media donde model_id == folderName
        try {
            $medias = Medium::where('model_id', $folderName)->get();
            foreach ($medias as $media) {
                // Intentar borrar archivo físico si existe (basado en disk/file_name)
                try {
                    if (!empty($media->file_name)) {
                        $disk = $media->disk ?? 'public';
                        $filePath = ($disk === 'public') ? ('uploads/' . $folderName . '/' . $media->file_name) : $media->file_name;
                        if (Storage::disk($disk)->exists($filePath)) {
                            Storage::disk($disk)->delete($filePath);
                        }
                    }
                } catch (\Exception $e) {
                    // ignore
                }
                $media->delete();
            }
        } catch (\Exception $e) {
            // ignore
        }

        return response(null, Response::HTTP_NO_CONTENT);
        
    }

    public function storeMedia(Request $request)
    {
        abort_if(Gate::none(['document_bussine_create', 'document_bussine_edit']), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        //return $request->all();

        if ($request->has('size')) {
            $this->validate($request, [
                'file' => 'max:' . $request->input('size') * 1024,
            ]);
        }

        $model         = new DocumentBussine();
        $model->id     = $request->input('model_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('file')->toMediaCollection($request->input('collection_name'));

        return response()->json($media, Response::HTTP_CREATED);
    }

    public function storeAllDocuments(Request $request)
    {//return response()->json(['message' => $request->all()], Response::HTTP_NOT_IMPLEMENTED);
        $documents = [];

        foreach($request->all() as $key => $document){


            $documentBussine = DocumentBussine::create(
                [
                    'bussine_id' => $document['bussines_id'],
                    'document_requirement_id' => $document['id'],
                    'registration_date' => $document['registration_date'],
                    'status'          => 'pending'
                ]);
            
            $this->base64ToImage($document, $documentBussine);
            $documentBussine['file'] = $documentBussine->file->getUrl();
            
            array_push($documents, $documentBussine);
            
            //$documentBussine->addMedia(storage_path('storage/upload_documents/' . basename($document->file)))->toMediaCollection('file');
        }

        /* $data  = [
            'title'         => 'RECEPCIÓN DE DOCUMENTOS',
            'description'   => 'Tus documentos han sido cargados exitosamente, en los proximos días seran revisados y recibiras en tu perfil la aprobación o rechazo del mismo',
            'type'          => 'doc_upload_busine',
            'action'        => 'cargado sus Documentos para su debida revisión y aprobación ', 
            'section'       => 'Conapdis', 
            'model_name'    => 'DocumentBussine',
            'model'         => $documents,
            'message'       => 'Ducumento Registrado con exito'

        ]; */

        $busine_data = auth()->user()->busine->load(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe','expedient']);

        $inspection_unit = InspeccionUnit::where('state_id', $busine_data->estado_id)
                                        ->where('municipality_id', $busine_data->municipio_id)
                                        ->first();
                                        
        if(!$inspection_unit){
            $inspection_unit = InspeccionUnit::first();
        }
   
        if(auth()->user()->busine){
            $year_current = date("Y");

            $inspExiste = InspectionRequest::where('bussine_id', auth()->user()->busine->id)->whereYear('created_at', $year_current)->first();

            if(!$inspExiste){
                $inspectionRequest = InspectionRequest::create([
                    'payroll_number'      => ($busine_data->expedient) ? $busine_data->expedient->num_expedient : '',
                    'file_number'         => ($busine_data->expedient) ? $busine_data->expedient->num_expedient : '',
                    'date'                => now(),
                    'inspection_unit_id'  => ($inspection_unit) ? $inspection_unit->id : null,
                    'bussine_id'          => $busine_data->id,
                    'expedient_id'        => ($busine_data->expedient) ? $busine_data->expedient->id : null,
                    'state_id'            => ($busine_data) ? $busine_data->estado_id : '',
                    'country_id'          => 1,
                    'municipality_id'     => ($busine_data) ? $busine_data->municipio_id : '',
                    'parishe_id'          => ($busine_data) ? $busine_data->parroquia_id : '',
                ]);
            }
        }
        

       
        /* $data2["email"]               = auth()->user()->email;
        $data2["title"]                  = "RECEPCIÓN DE DOCUMENTOS";
        $data2["type"]                   = "doc_upload_busine";
        $data2["body"]                   = "Gracias por cargar tus documentos a CONAPDIS";
        $data["description"]             = "CONAPDIS Notifica que se han recibido sus documentos sastifactoriamente, los cuales seran revisados y verificados";
        $data2["busine"]                 = $busine_data;
        $data2["inspectionRequest"]      = $inspectionRequest->load(['inspection_unit']); */

        

        /* $pdf = \PDF::loadView('admin.mail.busine_documents', $data2);


        Mail::send('busine_mail', $data, function ($message) use ($data2, $pdf) {
            $message->to($data2["email"], $data2["email"])
                //->from("conapdis@conapdis.gob.ve","EmailConapdis")
                ->subject($data2["title"])
                ->attachData($pdf->output(), "Constancia_Recepcion_Documentos.pdf");
        }); */

        return response()->json(['data' => $documents])
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function base64ToImage($request, $documentBussine) 
    {
        $folderPath = 'storage/upload_documents/';
        
        $image_parts = explode(";base64,", $request['file']);

        $array1 = explode(';', $request['file']);
        $array2 = explode('/', $array1[0]);

        $image_type = $array2[1];
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = uniqid() . '.'.$image_type;
        $file = $folderPath . $fileName;

        
        $documentBussine->addMediaFromBase64($request['file'])->usingFileName($fileName)->usingName($fileName)->toMediaCollection('file');
        
        //file_put_contents($file, $image_base64);

        return $fileName;
    }

    /* public function documentForBusine(Request $request)
    {
        $documents = DocumentBussine::with(['bussine', 'documentRequirement'])
                                    ->where('bussine_id', 1)
                                    ->get();

        
    } */
    public function getDocuments($busine_id)
    {
        $documents = DocumentBussine::with(['busine', 'document_requirement'])
            ->where('bussine_id', $busine_id)
            ->whereHas('document_requirement', function($q) {
                $q->where('is_active', 1)->where('visibility_in', 1);
            })
            ->get();

        $result = [];
        foreach ($documents as $document) {
            $result[] = [
                'id' => $document->document_requirement ? $document->document_requirement->id : null,
                'title' => $document->document_requirement ? $document->document_requirement->title : null,
                'status' => $document->status,
                'file_url' => ($document->file) ? $document->file->getUrl() : null,
                'registration_date' => $document->registration_date,
                'document_bussine_id' => $document->id,
            ];
        }
        return response()->json(['documents' => $result]);
    }

    public function getRequiredDocuments($busine_id= null)
    {
        $result = [];
        if (!empty($busine_id)) {
            $requirements = DocumentRequirement::where('is_active', 1)->where('visibility_in', 2)->get();
            foreach ($requirements as $req) {
                 $documentFile = $req->docBusineGet($busine_id);
                $document = DocumentBussine::where('bussine_id', $busine_id)
                    ->where('document_requirement_id', $req->id)
                    ->first();
                $result[] = [
                    'id' => $req->id,
                    'title' => $req->title,
                    'status' => $document ? $document->status : null,
                    'file_url' => ($documentFile && $documentFile->file) ? $documentFile->file->getUrl() : '',
                    'registration_date' => $document ? $document->registration_date : null,
                    'document_bussine_id' => $document ? $document->id : null,
                    'visibility_in' => $req->visibility_in,
                    'is_active' => $req->is_active,
                    'is_required' => $req->is_required,
                    'max_size' => $req->max_size_upload,
                ];
            }
        } else {
            $requirements = DocumentRequirement::where('is_active', 1)->where('visibility_in', 2)->get();
            foreach ($requirements as $req) {
                $result[] = [
                    'id' => $req->id,
                    'title' => $req->title,
                    'status' => null,
                    'file_url' => '',
                    'registration_date' => null,
                    'document_bussine_id' => null,
                    'visibility_in' => $req->visibility_in,
                    'is_active' => $req->is_active,
                    'is_required' => $req->is_required,
                    'max_size' => $req->max_size_upload,
                ];
            }
        }
        return response()->json(['documents' => $result]);
    }

    public function getRequiredDocumentsBusines($busine_id= null)
    {
        $result = [];
        if (!empty($busine_id)) {
            $requirements = DocumentRequirement::where('is_active', 1)->where('visibility_in', 1)->get();
            foreach ($requirements as $req) {
                 $documentFile = $req->docBusineGet($busine_id);
                $document = DocumentBussine::where('bussine_id', $busine_id)
                    ->where('document_requirement_id', $req->id)
                    ->first();
                $result[] = [
                    'id' => $req->id,
                    'title' => $req->title,
                    'status' => $document ? $document->status : null,
                    'file_url' => ($documentFile && $documentFile->file) ? $documentFile->file->getUrl() : '',
                    'registration_date' => $document ? $document->registration_date : null,
                    'document_bussine_id' => $document ? $document->id : null,
                    'visibility_in' => $req->visibility_in,
                    'is_active' => $req->is_active,
                    'is_required' => $req->is_required,
                    'max_size' => $req->max_size_upload,
                ];
            }
        } 
        return response()->json(['documents' => $result]);
    }


}
