<?php

namespace App\Http\Controllers\Admin;

use DB;
use Auth;
use Gate;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\Busine;
use App\Models\TaskTag;
use App\Helpers\Utilities;
use App\Models\TaskStatus;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Models\InspectionRequest;
use App\Models\DocumentRequirement;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\InspectionRequestUser;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\MassDestroyTaskRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Notifications\DataChangeEmailNotification;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TaskController extends Controller
{
    use MediaUploadingTrait;

    protected $_table = "tasks";
    protected $_module = "admin/tasks";
    protected $_model = Task::class;
    protected $_title = "Listado de Tareas";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, ['status', 'tags', 'assigned_to', 'media']);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }


    public function create()
    {
        abort_if(Gate::denies('task_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $statuses = TaskStatus::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $tags = TaskTag::get(['slug', 'name', 'id']);

        $assigned_tos = User::where('id', Auth::user()->id)->first();

        $bussines       = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $task = new Task;

        return view('admin.tasks.create', compact('assigned_tos', 'statuses', 'bussines', 'tags', 'task'));
    }

    public function store(StoreTaskRequest $request)
    {
        $now = Carbon::now();
        $task = Task::create([
            'name'                  => $request->name,
            'description'           => $request->name, //$request->description,
            'due_date'              => Carbon::parse($request->due_date)->format('Y-m-d'),
            'assigned_to_id'        => $request->assigned_to_id,
            'status_id'             => 1, //$request->status_id,
            'created_by_id'         => Auth::user()->id,
            'busine_id'             => (isset($request->is_inspection)) ? $request->busine_id : null,
            'is_inspection'         => 0 //(isset($request->is_inspection)) ? 1 : 0

        ]);

        /* if(isset($request->is_inspection)){

            $inspReq    =   InspectionRequest::where('bussine_id', $request->busine_id)->first();

            if(isset($inspReq)){
                
                $inspecReqUser  =   InspectionRequestUser::where('inspection_request_id', $inspReq->id)->first();
                
                if($inspecReqUser){
                    $inspecReqUser->date_inspection = Carbon::parse($request->due_date)->format('Y-m-d');
                    $inspecReqUser->update();
                }
                
            }
            
        } */

        $task->tags()->sync($request->input('tags'));
        if ($request->input('attachment', false)) {
            $task->addMedia(storage_path('tmp/uploads/' . basename($request->input('attachment'))))->toMediaCollection('attachment');
        }

        /* if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $task->id]);
        } */

        return redirect()->route('admin.tasks.index');
    }

    public function edit(Task $task)
    {
        abort_if(Gate::denies('task_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $statuses = TaskStatus::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $tags = TaskTag::get(['slug', 'name', 'id']);

        $assigned_tos = User::where('id', Auth::user()->id)->first();

        $bussines       = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $task->load('status', 'tags', 'assigned_to');

        return view('admin.tasks.edit', compact('assigned_tos', 'statuses', 'tags', 'task', 'bussines'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update([
            'name'                  => $request->name,
            'description'           => $request->name, //$request->description,
            'due_date'              => Carbon::parse($request->due_date)->format('Y-m-d'),
            'assigned_to_id'        => $request->assigned_to_id,
            'status_id'             => 1, //$request->status_id,
            'created_by_id'         => Auth::user()->id,
            'busine_id'             => (isset($request->is_inspection)) ? $request->busine_id : null,
            'is_inspection'         => 0, //(isset($request->is_inspection)) ? 1 : 0

        ]);

        /*  if(isset($request->is_inspection)){

            $inspReq    =   InspectionRequest::where('bussine_id', $request->busine_id)->first();

            if(isset($inspReq)){

                $inspecReqUser  =   InspectionRequestUser::where('inspection_request_id', $inspReq->id)->first();
                if($inspecReqUser){
                    $inspecReqUser->date_inspection = Carbon::parse($request->due_date)->format('Y-m-d');
                    $inspecReqUser->update();
                }
            }
        } */

        $task->tags()->sync($request->input('tags'));
        /* if ($request->input('attachment', false)) {
            if (!$task->attachment || $request->input('attachment') !== $task->attachment->file_name) {
                if ($task->attachment) {
                    $task->attachment->delete();
                }
                $task->addMedia(storage_path('tmp/uploads/' . basename($request->input('attachment'))))->toMediaCollection('attachment');
            }
        } elseif ($task->attachment) {
            $task->attachment->delete();
        } */

        return redirect()->route('admin.tasks.index');
    }

    public function show(Task $task)
    {
        abort_if(Gate::denies('task_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $task->load('status', 'tags', 'assigned_to');

        return view('admin.tasks.show', compact('task'));
    }

    public function destroy(Task $task)
    {
        abort_if(Gate::denies('task_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $task->delete();

        return back();
    }

    public function massDestroy(MassDestroyTaskRequest $request)
    {
        Task::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('task_create') && Gate::denies('task_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new Task();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }

    public function get(Request $request)
    {
        $now = Carbon::now();

        $task = [];
        if (Utilities::userIsRole(['super_admin','presidenta'])) {
            $task = Task::whereNull('deleted_at')
                ->whereNotNull('due_date')
                ->distinct()
                ->get()
                ->map(function ($task) use ($now) {
                    $user = User::find($task->assigned_to_id);
                    return [
                        'id'          => $task->id,
                        'name'        => $task->name,
                        'colour'      => $user->colour,
                        'due_date'    => Carbon::parse($task->due_date)->format('Y-m-d H:i:s'),
                        'description' => $task->description,
                    ];
                });
        } else if (Utilities::userIsRole(['director','gerente','coord_nac_fiscalizacion'])) {
            // Obtengo solo los ID de los dos Roles
            $super = Utilities::resolveRoleByCode('super_admin');
            $presi = Utilities::resolveRoleByCode('presidenta');
            $roleIds = collect([$super?->id, $presi?->id])->filter();

            // Obtengo los ID de los usuarios con rol super_admin y presidenta
            $roleUserIds = DB::table('users')->whereIn('role_id', $roleIds)->pluck('id');

            // Ves todo menos presidente y superAdmin
            $task = Task::whereNull('deleted_at')
                ->whereNotNull('due_date')
                ->whereNotIn('created_by_id', $roleUserIds)
                ->distinct()
                ->get()
                ->map(function ($task) use ($now) {
                    $user = User::find($task->assigned_to_id);
                    return [
                        'id'          => $task->id,
                        'name'        => $task->name,
                        'colour'      => $user->colour,
                        'due_date'    => Carbon::parse($task->due_date)->format('Y-m-d H:i:s'),
                        'description' => $task->description,
                    ];
                });
        } else if (Utilities::userIsRole('ufe')) {
            // Unidad de Fiscalización Estadal: actividades de su estado
            $userIds = User::where('id_estado', Auth::user()->id_estado)->pluck('id');
            $task = Task::whereIn('created_by_id', $userIds)
                ->orWhereIn('assigned_to_id', $userIds)
                ->whereNull('deleted_at')
                ->whereNotNull('due_date')
                ->distinct()
                ->get()
                ->map(function ($task) use ($now) {
                    $user = User::find($task->assigned_to_id);
                    return [
                        'id'             => $task->id,
                        'name'           => $task->name,
                        'colour'         => $user->colour,
                        'due_date'       => Carbon::parse($task->due_date)->format('Y-m-d H:i:s'),
                        'description'    => $task->description,
                        'created_by_id'  => $task->created_by_id,
                        'assigned_to_id' => $task->assigned_to_id,
                    ];
                });
        } else if (Utilities::userIsRole('ufm')) {
            // Unidad de Fiscalización Municipal: actividades de su municipio
            $userIds = User::where('municipality_id', Auth::user()->municipality_id)->pluck('id');
            $task = Task::whereIn('created_by_id', $userIds)
                ->orWhereIn('assigned_to_id', $userIds)
                ->whereNull('deleted_at')
                ->whereNotNull('due_date')
                ->distinct()
                ->get()
                ->map(function ($task) use ($now) {
                    $user = User::find($task->assigned_to_id);
                    return [
                        'id'             => $task->id,
                        'name'           => $task->name,
                        'colour'         => $user->colour,
                        'due_date'       => Carbon::parse($task->due_date)->format('Y-m-d H:i:s'),
                        'description'    => $task->description,
                        'created_by_id'  => $task->created_by_id,
                        'assigned_to_id' => $task->assigned_to_id,
                    ];
                });
        } else {
            $task = Task::whereNull('deleted_at')
                ->whereNotNull('due_date')
                ->distinct()
                ->where('assigned_to_id', Auth::user()->id)
                ->get()
                ->map(function ($task) use ($now) {
                    $user = User::find($task->assigned_to_id);
                    return [
                        'id'             => $task->id,
                        'name'           => $task->name,
                        'colour'         => $user->colour,
                        'due_date'       => Carbon::parse($task->due_date)->format('Y-m-d H:i:s'),
                        'description'    => $task->description,
                        'created_by_id'  => $task->created_by_id,
                        'assigned_to_id' => $task->assigned_to_id,
                    ];
                });
        }

        return response()->json($task);
    }

    public function save(Request $request)
    {

        if ($request->id) {

            $task = Task::find($request->id);

            if ($task) {
                $task->update([
                    'name'                  => $request->name,
                    'description'           => $request->description,
                    'due_date'              => Carbon::parse($request->due_date)->format('Y-m-d'),
                    'assigned_to_id'        => $request->assigned_to_id,
                    'status_id'             => $request->status_id,
                    'busine_id'             => (isset($request->is_inspection)) ? $request->busine_id : null,
                    'is_inspection'         => (isset($request->is_inspection)) ? 1 : 0

                ]);

                if (isset($request->is_inspection)) {

                    $inspReq    =   InspectionRequest::where('bussine_id', $request->busine_id)->first();

                    if (isset($inspReq)) {

                        $inspecReqUser  =   InspectionRequestUser::where('inspection_request_id', $inspReq->id)->first();

                        if ($inspecReqUser) {
                            $inspecReqUser->date_inspection = Carbon::parse($request->due_date)->format('Y-m-d');
                            $inspecReqUser->save();
                        }
                    }
                }

                $task->tags()->sync($request->input('tags', []));
                if ($request->ajax()) {
                    return response()->json(['message1' => trans('cruds.task.title_singular'), 'message2' => 'Actualizado']);
                } else {
                    return redirect()->route('admin.tasks.index');
                }
            }
        } else {

            $now = Carbon::now();

            $task = Task::create([
                'name'                  => $request->name,
                'description'           => $request->description,
                'due_date'              => Carbon::parse($request->due_date)->format('d-m-Y'),
                'assigned_to_id'        => $request->assigned_to_id,
                'status_id'             => $request->status_id,
                'created_by_id'         => Auth::user()->id,
                'busine_id'             => (isset($request->is_inspection)) ? $request->busine_id : null,
                'is_inspection'         => (isset($request->is_inspection)) ? 1 : 0

            ]);
            $task->tags()->sync($request->input('tags', []));

            if (isset($request->is_inspection)) {

                $inspReq    =   InspectionRequest::where('bussine_id', $request->busine_id)->first();
                InspectionRequest::with('inspector')->where('bussine_id', $request->busine_id)->orderBy('id', 'desc')->first();

                if (isset($inspReq)) {

                    $inspecReqUser  =   InspectionRequestUser::where('inspection_request_id', $inspReq->id)->first();
                    $inspecReqUser->date_inspection = Carbon::parse($request->due_date)->format('Y-m-d');
                    $inspecReqUser->save();
                }
            }

            if ($request->ajax()) {
                return response()->json(['message1' => trans('cruds.task.title_singular'), 'message2' => 'Creado']);
            } else {
                return redirect()->route('admin.tasks.index');
            }
        }
    }

    public function showData($id)
    {
        $task = Task::with('tags')->find($id);
        return response()->json(['list' => $task]);
    }



    public function deleteTask(Request $request)

    {

        $task = Task::find($request->id);



        $task->delete();

        return 1;
    }

    public function saveUpdate(Request $request)
    {

        $task = Task::find($request->id);

        $task->update([
            'due_date'              => Carbon::parse($request->due_date)->format('d-m-Y')
        ]);

        return response()->json(['message1' => trans('cruds.task.title_singular'), 'message2' => 'Actualizado']);
    }
}
