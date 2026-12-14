<?php

namespace App\Observers;

use App\Models\DocumentRequirement;
use App\Notifications\DataChangeEmailNotification;
use Illuminate\Support\Facades\Notification;

class DocumentRequirementActionObserver
{
    /* public function created(DocumentRequirement $model)
    {
        $data  = ['action' => 'created', 'model_name' => 'DocumentRequirement'];
        $users = \App\Models\User::whereHas('roles', function ($q) {
            return $q->where('title', 'Admin');
        })->get();
       // Notification::send($users, new DataChangeEmailNotification($data));
    }

    public function updated(DocumentRequirement $model)
    {
        $data  = ['action' => 'updated', 'model_name' => 'DocumentRequirement'];
        $users = \App\Models\User::whereHas('roles', function ($q) {
            return $q->where('title', 'Admin');
        })->get();
       // Notification::send($users, new DataChangeEmailNotification($data));
    }

    public function deleting(DocumentRequirement $model)
    {
        $data  = ['action' => 'deleted', 'model_name' => 'DocumentRequirement'];
        $users = \App\Models\User::whereHas('roles', function ($q) {
            return $q->where('title', 'Admin');
        })->get();
        //Notification::send($users, new DataChangeEmailNotification($data));
    }
} */
}