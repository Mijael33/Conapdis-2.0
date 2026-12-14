<?php

namespace App\Observers;

use App\Models\Busine;
use App\Helpers\Utilities;
use App\Models\DocumentBussine;
use App\Models\DocumentRequirement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DataChangeEmailNotification;

class DocumentBussineActionObserver
{
    /*public function created(DocumentBussine $model)
    {
        $data  = [
                    'title'      => 
                    'action'     => 'created', 
                    'model_name' => 'DocumentBussine',
                    'model'      => $model,
                    'message'    => 'Ducumento Registrado con exito'

                ];

        $users = \App\Models\User::whereHas('roles', function ($q) { 
                                    return $q->where('slug', 'user_empresa'); 
                                })->get();
        Notification::send($users, new DataChangeEmailNotification($data));
    }*/

     public function updated(DocumentBussine $model)
    {
        /* $docRequerimentIds = DocumentRequirement::where('is_active', 1)->pluck('id')->toArray();
        $documentBuss   =   DocumentBussine::whereIn('document_requirement_id', $docRequerimentIds)
                                            ->where('bussine_id', $model->bussine_id)
                                            ->get();
                                            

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
            $data["document_requeriments"]   = DocumentRequirement::where('is_active', 1)->get(); */

            /* Mail::send('busine_mail', $data, function ($message) use ($data) {
                $message->to($data["email"], $data["email"])     
                    ->subject($data["title"]);
            }); */
    }
}

    /*public function deleting(DocumentBussine $model)
    {
        $data  = ['action' => 'deleted', 'model_name' => 'DocumentBussine'];
        $users = \App\Models\User::whereHas('roles', function ($q) { return $q->where('slug', 'user_empresa'); })->get();
        //Notification::send($users, new DataChangeEmailNotification($data));
    } */
//}
