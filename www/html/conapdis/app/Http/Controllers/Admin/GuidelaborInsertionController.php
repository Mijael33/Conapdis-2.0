<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyGuidelaborInsertionRequest;
use App\Http\Requests\StoreGuidelaborInsertionRequest;
use App\Http\Requests\UpdateGuidelaborInsertionRequest;
use App\Models\GuideInspection;
use App\Models\GuidelaborInsertion;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class GuidelaborInsertionController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('guidelabor_insertion_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = GuidelaborInsertion::with(['guide_inspection'])->select(sprintf('%s.*', (new GuidelaborInsertion)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'guidelabor_insertion_show';
                $editGate      = 'guidelabor_insertion_edit';
                $deleteGate    = 'guidelabor_insertion_delete';
                $crudRoutePart = 'guidelabor-insertions';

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
            $table->editColumn('ejecutivos', function ($row) {
                return $row->ejecutivos ? $row->ejecutivos : '';
            });
            $table->editColumn('empleados', function ($row) {
                return $row->empleados ? $row->empleados : '';
            });
            $table->editColumn('obreros', function ($row) {
                return $row->obreros ? $row->obreros : '';
            });
            $table->editColumn('total_nomina', function ($row) {
                return $row->total_nomina ? $row->total_nomina : '';
            });
            $table->addColumn('guide_inspection_date_inspection', function ($row) {
                return $row->guide_inspection ? $row->guide_inspection->date_inspection : '';
            });

            $table->editColumn('guide_inspection.num_guia', function ($row) {
                return $row->guide_inspection ? (is_string($row->guide_inspection) ? $row->guide_inspection : $row->guide_inspection->num_guia) : '';
            });
            $table->editColumn('de_20_a_39', function ($row) {
                return $row->de_20_a_39 ? GuidelaborInsertion::DE_20_A_39_RADIO[$row->de_20_a_39] : '';
            });
            $table->editColumn('de_40_a_59', function ($row) {
                return $row->de_40_a_59 ? GuidelaborInsertion::DE_40_A_59_RADIO[$row->de_40_a_59] : '';
            });
            $table->editColumn('de_60_a_79', function ($row) {
                return $row->de_60_a_79 ? GuidelaborInsertion::DE_60_A_79_RADIO[$row->de_60_a_79] : '';
            });
            $table->editColumn('de_80_a_99', function ($row) {
                return $row->de_80_a_99 ? GuidelaborInsertion::DE_80_A_99_RADIO[$row->de_80_a_99] : '';
            });
            $table->editColumn('de_100_a_119', function ($row) {
                return $row->de_100_a_119 ? GuidelaborInsertion::DE_100_A_119_RADIO[$row->de_100_a_119] : '';
            });
            $table->editColumn('supera_num_119', function ($row) {
                return $row->supera_num_119 ? $row->supera_num_119 : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'guide_inspection']);

            return $table->make(true);
        }

        return view('admin.guidelaborInsertions.index');
    }

    public function create()
    {
        abort_if(Gate::denies('guidelabor_insertion_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guide_inspections = GuideInspection::pluck('date_inspection', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.guidelaborInsertions.create', compact('guide_inspections'));
    }

    public function store(StoreGuidelaborInsertionRequest $request)
    {
        $guidelaborInsertion = GuidelaborInsertion::create($request->all());

        return redirect()->route('admin.guidelabor-insertions.index');
    }

    public function edit(GuidelaborInsertion $guidelaborInsertion)
    {
        abort_if(Gate::denies('guidelabor_insertion_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guide_inspections = GuideInspection::pluck('date_inspection', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guidelaborInsertion->load('guide_inspection');

        return view('admin.guidelaborInsertions.edit', compact('guide_inspections', 'guidelaborInsertion'));
    }

    public function update(UpdateGuidelaborInsertionRequest $request, GuidelaborInsertion $guidelaborInsertion)
    {
        $guidelaborInsertion->update($request->all());

        return redirect()->route('admin.guidelabor-insertions.index');
    }

    public function show(GuidelaborInsertion $guidelaborInsertion)
    {
        abort_if(Gate::denies('guidelabor_insertion_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guidelaborInsertion->load('guide_inspection');

        return view('admin.guidelaborInsertions.show', compact('guidelaborInsertion'));
    }

    public function destroy(GuidelaborInsertion $guidelaborInsertion)
    {
        abort_if(Gate::denies('guidelabor_insertion_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guidelaborInsertion->delete();

        return back();
    }

    public function massDestroy(MassDestroyGuidelaborInsertionRequest $request)
    {
        $guidelaborInsertions = GuidelaborInsertion::find(request('ids'));

        foreach ($guidelaborInsertions as $guidelaborInsertion) {
            $guidelaborInsertion->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
