<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Helpers\Paginate;
use App\Models\TaskStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskStatusRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyTaskStatusRequest;
class TaskStatusController extends Controller
{
    protected $_table = "task_statuses";
    protected $_module = "admin/task-statuses";
    protected $_model = TaskStatus::class;
    protected $_title = "Listado Estatus de Tareas";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, []);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('task_status_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.task-statuses.create');
    }

    public function store(StoreTaskStatusRequest $request)
    {
        $taskStatus = TaskStatus::create($request->all());

        return redirect()->route('admin.task-statuses.index');
    }

    public function edit(TaskStatus $taskStatus)
    {
        abort_if(Gate::denies('task_status_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.task-statuses.edit', compact('taskStatus'));
    }

    public function update(UpdateTaskStatusRequest $request, TaskStatus $taskStatus)
    {
        $taskStatus->update($request->all());

        return redirect()->route('admin.task-statuses.index');
    }

    public function show(TaskStatus $taskStatus)
    {
        abort_if(Gate::denies('task_status_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.task-statuses.show', compact('taskStatus'));
    }

    public function destroy(TaskStatus $taskStatus)
    {
        abort_if(Gate::denies('task_status_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $taskStatus->delete();

        return back();
    }

    public function massDestroy(MassDestroyTaskStatusRequest $request)
    {
        TaskStatus::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
