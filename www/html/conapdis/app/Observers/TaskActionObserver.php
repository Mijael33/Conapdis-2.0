<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\Busine;
use App\Helpers\Utilities;
use App\Models\DocumentBussine;
use App\Models\DocumentRequirement;
use App\Models\InspectionRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DataChangeEmailNotification;

class TaskActionObserver
{
    public function created(Task $model)
    {
        if($model->is_inspection == 1){
            /* $busine = Busine::find($model->busine_id);
            
            $user = $busine->user()->orderBy('id', 'desc')->first();
            $inspecReqUser = InspectionRequest::with('inspector')->where('bussine_id', $model->busine_id)->orderBy('id', 'desc')->first();
            
            $data_notify  = [
                'title'         => 'ASIGNACIÓN DE SOLICITUD DE INSPECCIÓN',
                'description'   => 'Proceso de Asignación de cita para la Inspección de la entidad de trabajo',
                'type'          => 'inspection_request_date',
                'action'        => 'Creación de Tareas', 
                'section'       => 'Task',
                'model_name'    => 'Task',
                'model'         =>  $model,
                'message'       => 'Docuemntos de Empresa en Verificación',
                'inspecReqUser'  =>  $inspecReqUser

            ];

            $user->notify(new DataChangeEmailNotification($data_notify));

            $data["email"]                  = $user->email;
            $data["title"]                  = "ASIGNACIÓN DE SOLICITUD DE INSPECCIÓN";
            $data["type"]                   = "inspection_request_date";
            $data["description"]            = "CONAPDIS Notifica que el Proceso de Asignación de cita para inspección de Emresa fue generado";
            $data["body"]                   = "Gracias por COMUNICARTE a CONAPDIS";
            $data["inspecReqUser"]          = $inspecReqUser;
            $data["busine"]                 = $busine;
            $data["document_requeriments"]   = DocumentRequirement::where('is_active', 1)->get(); */

            /* Mail::send('busine_mail', $data, function ($message) use ($data) {
                $message->to($data["email"], $data["email"])
                    ->subject($data["title"]);
            }); */
        }
        
    }

     /* public function updated(DocumentBussine $model)
    {
        $docRequerimentIds = DocumentRequirement::where('is_active', 1)->pluck('id')->toArray();
        $documentBuss   =   DocumentBussine::whereIn('document_requirement_id', $docRequerimentIds)->where('bussine_id', $model->bussine_id)->get();

        $data  = [
            'title'         => 'VERIFICACIÓN DE DOCUMENTOS',
            'description'   => 'PROCESO DE VERIFICACIÓN DE DOCUMENTOS FINALIZADO',
            'type'          => 'documents_aproved',
            'action'        => 'Actualizando status de documenots enviados', 
            'section'       => 'Documentos de Empresas',
            'model_name'    => 'DocumentBussine',
            'model'         =>  $model->with('document_requirement')->first(),
            'message'       => 'Docuemntos de Empresa en Verificación',
            'documentBuss'  =>  $documentBuss

        ];

        if(Utilities::validateAllDocumentsUpload($model->bussine_id)){

            $busine = Busine::find($model->bussine_id);
            $user = $busine->user()->orderBy('id', 'desc')->first();
            $user->notify(new DataChangeEmailNotification($data));

            $data["email"]                  = $user->email;
            $data["title"]                  = "REVISIÓN DE DOCUMENTOS";
            $data["type"]                   = "document_aproved";
            $data["description"]            = "CONAPDIS Notifica que el el proceso de Revisión de documentos enviados inicio su proceso";
            $data["body"]                   = "Gracias por registrarte a CONAPDIS";
            $data["documentBuss"]           = $documentBuss;
            $data["busine"]                 = $busine;
            $data["document_requeriments"]   = DocumentRequirement::where('is_active', 1)->get();

            Mail::send('busine_mail', $data, function ($message) use ($data) {
                $message->to($data["email"], $data["email"])
                    
                    ->subject($data["title"]);
            });
            
        }
    } */

    /*public function deleting(DocumentBussine $model)
    {
        $data  = ['action' => 'deleted', 'model_name' => 'DocumentBussine'];
        $users = \App\Models\User::whereHas('roles', function ($q) { return $q->where('slug', 'user_empresa'); })->get();
        //Notification::send($users, new DataChangeEmailNotification($data));
    } */
}
