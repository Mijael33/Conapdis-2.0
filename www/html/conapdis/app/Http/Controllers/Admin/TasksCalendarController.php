<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\Task;
use App\Models\User;
use App\Models\Busine;
use App\Models\TaskTag;
use App\Models\Modulo;
use App\Helpers\Utilities;
use App\Models\TaskStatus;
use App\Http\Controllers\Controller;

class TasksCalendarController extends Controller
{
    public function index()
    {
    if(Utilities::userIsRole('inspector')){
            $events = Task::whereNotNull('due_date')->where('assigned_to_id', Auth::user()->id)->get();
        } else {
            $events = Task::whereNotNull('due_date')->get();
        }

        $statuses = TaskStatus::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');



        $assigned_tos = User::join('modulos', 'fos_user.modulo_id', '=', 'modulos.id')
            ->where('modulos.slug', 'fiscalizacion')
            ->select('fos_user.*')
            ->get();

        $bussines       = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $task = new Task;

        $tags = TaskTag::get(['slug', 'name', 'id']);

        return view('admin.tasksCalendars.index', compact('events', 'statuses', 'tags', 'assigned_tos', 'bussines', 'task'));
    }
}
