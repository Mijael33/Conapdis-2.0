<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyOccupationTypeRequest;
use App\Http\Requests\StoreOccupationTypeRequest;
use App\Http\Requests\UpdateOccupationTypeRequest;
use App\Models\OccupationType;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class OccupationTypesController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('occupation_type_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = OccupationType::orderBy('name', 'asc')->query()->select(sprintf('%s.*', (new OccupationType)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'occupation_type_show';
                $editGate      = 'occupation_type_edit';
                $deleteGate    = 'occupation_type_delete';
                $crudRoutePart = 'occupation-types';

                return view('partials.datatablesActions', compact(
                    'viewGate',
                    'editGate',
                    'deleteGate',
                    'crudRoutePart',
                    'row'
                ));
            });

            $table->editColumn('id', function ($row) {
                return $row->id ? $row->id : '';
            });
            $table->editColumn('name', function ($row) {
                return $row->name ? $row->name : '';
            });

            $table->rawColumns(['actions', 'placeholder']);

            return $table->make(true);
        }

        return view('admin.occupationTypes.index');
    }

    public function create()
    {
        abort_if(Gate::denies('occupation_type_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.occupationTypes.create');
    }

    public function store(StoreOccupationTypeRequest $request)
    {
        $occupationType = OccupationType::create($request->all());

        return redirect()->route('admin.occupation-types.index');
    }

    public function edit(OccupationType $occupationType)
    {
        abort_if(Gate::denies('occupation_type_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.occupationTypes.edit', compact('occupationType'));
    }

    public function update(UpdateOccupationTypeRequest $request, OccupationType $occupationType)
    {
        $occupationType->update($request->all());

        return redirect()->route('admin.occupation-types.index');
    }

    public function show(OccupationType $occupationType)
    {
        abort_if(Gate::denies('occupation_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.occupationTypes.show', compact('occupationType'));
    }

    public function destroy(OccupationType $occupationType)
    {
        abort_if(Gate::denies('occupation_type_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $occupationType->delete();

        return back();
    }

    public function massDestroy(MassDestroyOccupationTypeRequest $request)
    {
        $occupationTypes = OccupationType::find(request('ids'));

        foreach ($occupationTypes as $occupationType) {
            $occupationType->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
