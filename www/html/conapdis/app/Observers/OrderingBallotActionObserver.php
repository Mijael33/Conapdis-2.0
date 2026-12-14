<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\Busine;
use App\Helpers\Utilities;
use App\Models\OrderingBallot;
use App\Models\DocumentBussine;
use App\Models\InspectionRequest;
use App\Models\DocumentRequirement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DataChangeEmailNotification;

class OrderingBallotActionObserver
{
    public function created(OrderingBallot $model)
    {
        /* $busine = Busine::find($model->busine_id);
            
        $user = $busine->user()->orderBy('id', 'desc')->first();
        
        
        $data_notify  = [
            'title'         => 'GENERAR BOLETA DE ORDENAMIENTO',
            'description'   => 'CONAPDIS informa que se ha generado la boleta de ordenamiento, resultado  de la inspección realizada revisa el perfil de tu cuenta',
            'type'          => 'ordeing_ballot',
            'action'        => 'Creación de Acta de cumplimiento', 
            'section'       => 'OrderingBallot',
            'model_name'    => 'OrderingBallot',
            'model'         =>  $model,
            'message'       => 'Boleta de Ordenamiento generada Exitosamente',

        ];

        $user->notify(new DataChangeEmailNotification($data_notify));

        $data["email"]                  = $user->email;
        $data["title"]                  = "GENERAR BOLETA DE ORDENAMIENTO";
        $data["type"]                   = "ordeing_ballot";
        $data["description"]            = "CONAPDIS informa que se ha generado la boleta de ordenamiento, resultado  de la inspección realizada revisa el perfil de tu cuenta";
        $data["body"]                   = "Gracias por COMUNICARTE a CONAPDIS";
        $data["busine"]                 = $busine;
        $data["ordeing_ballot"]         = $model; */

       /*  Mail::send('busine_mail', $data, function ($message) use ($data) {
            $message->to($data["email"], $data["email"])
                ->subject($data["title"]);
        }); */
        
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
