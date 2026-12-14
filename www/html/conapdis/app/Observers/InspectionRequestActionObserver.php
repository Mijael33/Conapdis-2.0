<?php

namespace App\Observers;

use App\Models\InspectionRequest;
use App\Notifications\DataChangeEmailNotification;
use Illuminate\Support\Facades\Notification;

class InspectionRequestActionObserver
{
    public function created(InspectionRequest $model)
    {
        /* $data  = ['action' => 'created', 'model_name' => 'InspectionRequest'];
        $users = \App\Models\User::whereHas('roles', function ($q) { return $q->where('slug', 'user_empresa'); })->get(); */
        //Notification::send($users, new DataChangeEmailNotification($data));
    }

    public function updated(InspectionRequest $model)
    {
        /* $data  = ['action' => 'updated', 'model_name' => 'InspectionRequest'];
        $users = \App\Models\User::whereHas('roles', function ($q) { return $q->where('slug', 'user_empresa'); })->get(); */
       // Notification::send($users, new DataChangeEmailNotification($data));
    }

    public function deleting(InspectionRequest $model)
    {
       /*  $data  = ['action' => 'deleted', 'model_name' => 'InspectionRequest'];
        $users = \App\Models\User::whereHas('roles', function ($q) { return $q->where('slug', 'user_empresa'); })->get(); */
       // Notification::send($users, new DataChangeEmailNotification($data));
    }
}
