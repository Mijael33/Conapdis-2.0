<?php

namespace App\Observers;

use App\Models\Busine;
use App\Notifications\DataChangeEmailNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class BusineActionObserver
{
    public function created(Busine $model)
    {
        /* $data  = [
            'title'         => 'REGISTRO DE EMPRESA',
            'description'   => 'Registro de Empresa satisfactorio',
            'type'          => 'busine_register',
            'action'        => 'creado su empresa satisfactoriamente ', 
            'section'       => 'Conapdis',
            'model_name'    => 'Busine',
            'model'         =>  $model,
            'message'       => 'Empresa Registrada con exito'

        ];
        $user = Auth::user();
        
        $user->notify(new DataChangeEmailNotification($data)); */
        //Notification::send($user, new DataChangeEmailNotification($data));
        
    }

    public function updated(Busine $model)
    {
        /* $data  = [
            'title'         => 'Actualizacion de Empresa',
            'description'   => 'Registro de Empresa satisfactorio',
            'type'          => 'busine_register',
            'action'        => 'created', 
            'model_name'    => 'Busine',
            'model'         =>  $model,
            'message'       => 'Empresa Registrada con exito'

        ];
        $users = \App\Models\User::whereHas('roles', function ($q) { return $q->where('slug', 'user_empresa'); })->get();
        Notification::send($users, new DataChangeEmailNotification($data)); */
    }

    public function deleting(Busine $model)
    {
        /* $data  = ['action' => 'deleted', 'model_name' => 'Busine'];
        $users = \App\Models\User::whereHas('roles', function ($q) { return $q->where('slug', 'user_empresa'); })->get();
        Notification::send($users, new DataChangeEmailNotification($data)); */
    }
}
