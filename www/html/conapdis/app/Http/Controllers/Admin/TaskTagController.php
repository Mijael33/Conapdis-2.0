<?php

namespace App\Http\Controllers\Admin;

use Gate;
use App\Models\TaskTag;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskTagRequest;
use App\Http\Requests\UpdateTaskTagRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyTaskTagRequest;

class TaskTagController extends Controller
{
    protected $_table = "task_tags";
    protected $_module = "admin/task-tags";
    protected $_model = TaskTag::class;
    protected $_title = "Listado de Etiquetas";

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
        abort_if(Gate::denies('task_tag_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $slugs = [
            ['text'   => 'Solicitud Inspeccion', 'value' => 'solicitud_inspeccion'],
            ['text'   => 'Actividad', 'value'   => 'actividad'],
            ['text'   => 'Agenda', 'value'   => 'agenda'] 
        ];
        
        return view('admin.task-tags.create', compact('slugs'));
    }

    public function store(StoreTaskTagRequest $request)
    {
        
        $taskTag = TaskTag::create($request->all());

        return redirect()->route('admin.task-tags.index');
    }

    public function edit(TaskTag $taskTag)
    {
        abort_if(Gate::denies('task_tag_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.task-tags.edit', compact('taskTag'));
    }

    public function update(UpdateTaskTagRequest $request, TaskTag $taskTag)
    {
        $taskTag->update($request->all());

        return redirect()->route('admin.task-tags.index');
    }

    public function show(TaskTag $taskTag)
    {
        abort_if(Gate::denies('task_tag_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.task-tags.show', compact('taskTag'));
    }

    public function destroy(TaskTag $taskTag)
    {
        abort_if(Gate::denies('task_tag_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $taskTag->delete();

        return back();
    }

    public function massDestroy(MassDestroyTaskTagRequest $request)
    {
        TaskTag::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
