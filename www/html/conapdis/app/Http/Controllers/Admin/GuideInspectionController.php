<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyGuideInspectionRequest;
use App\Http\Requests\StoreGuideInspectionRequest;
use App\Http\Requests\UpdateGuideInspectionRequest;
use App\Models\Busine;
use App\Models\Expedient;
use App\Models\GuideInspection;
use App\Models\InspeccionUnit;
use App\Models\InspectionRequest;
use App\Models\OccupationType;
use App\Models\Position;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class GuideInspectionController extends Controller
{
    protected $_table = "guide_inspections";
    protected $_module = "admin/guideInspections";
    protected $_model = GuideInspection::class;
    protected $_title = "Guía de Inspección";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        abort_if(Gate::denies('guide_inspection_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = GuideInspection::with(['inspection_unit', 'inspection_request', 'user_id_inspector', 'busine' => function ($query) {
                $query->where('status_id', 1);
            }])->select(sprintf('%s.*', (new GuideInspection)->table));

            /* GuideInspection::with(['inspection_unit', 'inspection_request', 'user_id_inspector', 'busine'])
                                    ->whereHas('busine', function ($query) {
                                                            $query->where('status_id', 1);
                                                        }) */
            dd($query);
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'guide_inspection_show';
                $editGate      = 'guide_inspection_edit';
                $deleteGate    = 'guide_inspection_delete';
                $crudRoutePart = 'guide-inspections';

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
            $table->editColumn('num_guia', function ($row) {
                return $row->num_guia ? $row->num_guia : '';
            });

            $table->addColumn('inspection_unit_name', function ($row) {
                return $row->inspection_unit ? $row->inspection_unit->name : '';
            });

            $table->editColumn('inspection_unit.type_unit', function ($row) {
                return $row->inspection_unit ? (is_string($row->inspection_unit) ? $row->inspection_unit : $row->inspection_unit->type_unit) : '';
            });
            $table->addColumn('inspection_request_payroll_number', function ($row) {
                return $row->inspection_request ? $row->inspection_request->payroll_number : '';
            });

            $table->editColumn('inspection_request.file_number', function ($row) {
                return $row->inspection_request ? (is_string($row->inspection_request) ? $row->inspection_request : $row->inspection_request->file_number) : '';
            });
            $table->addColumn('busine_company_name', function ($row) {
                return $row->busine ? $row->busine->nombre : '';
            });

            $table->editColumn('busine.rif', function ($row) {
                return $row->busine ? (is_string($row->busine) ? $row->busine : $row->busine->rif) : '';
            });
            $table->addColumn('user_name', function ($row) {
                return $row->user_id_inspector ? $row->user_id_inspector->name : '';
            });

            $table->editColumn('user.email', function ($row) {
                return $row->user_id_inspector ? (is_string($row->user_id_inspector) ? $row->user_id_inspector : $row->user_id_inspector->email) : '';
            });
            $table->editColumn('name_admin_designe', function ($row) {
                return $row->name_admin_designe ? $row->name_admin_designe : '';
            });
            $table->editColumn('last_name_admin_designe', function ($row) {
                return $row->last_name_admin_designe ? $row->last_name_admin_designe : '';
            });
            $table->editColumn('identity_card_admin', function ($row) {
                return $row->identity_card_admin ? $row->identity_card_admin : '';
            });
            $table->addColumn('position_name', function ($row) {
                return $row->position ? $row->position->nombre : '';
            });

            $table->editColumn('phone_admin', function ($row) {
                return $row->phone_admin ? $row->phone_admin : '';
            });
            $table->editColumn('email_admin', function ($row) {
                return $row->email_admin ? $row->email_admin : '';
            });
            $table->addColumn('occupation_type_name', function ($row) {
                return $row->occupation_type ? $row->occupation_type->name : '';
            });

            $table->addColumn('expedient_num_expedient', function ($row) {
                return $row->expedient ? $row->expedient->num_expedient : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'inspection_unit', 'inspection_request', 'busine', 'user_id_inspector', 'position', 'occupation_type', 'expedient']);

            return $table->make(true);
        }

        return view('admin.guideInspections.index');
    }

    public function create()
    {
        abort_if(Gate::denies('guide_inspection_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspection_units = InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspection_requests = InspectionRequest::pluck('payroll_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        $busines = Busine::pluck('company_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $users = User::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $positions = Position::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $occupation_types = OccupationType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $expedients = Expedient::pluck('num_expedient', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.guideInspections.create', compact('busines', 'expedients', 'inspection_requests', 'inspection_units', 'occupation_types', 'positions', 'users'));
    }

    public function store(StoreGuideInspectionRequest $request)
    {
        $guideInspection = GuideInspection::create($request->all());

        return redirect()->route('admin.guide-inspections.index');
    }

    public function edit(GuideInspection $guideInspection)
    {
        abort_if(Gate::denies('guide_inspection_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspection_units = InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspection_requests = InspectionRequest::pluck('payroll_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        $busines = Busine::pluck('company_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $users = User::pluck('first_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $positions = Position::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $occupation_types = OccupationType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $expedients = Expedient::pluck('num_expedient', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guideInspection->load('inspection_unit', 'inspection_request', 'busine', 'user_id_inspector', 'position', 'occupation_type', 'expedient');

        return view('admin.guideInspections.edit', compact('busines', 'expedients', 'guideInspection', 'inspection_requests', 'inspection_units', 'occupation_types', 'positions', 'users'));
    }

    public function update(UpdateGuideInspectionRequest $request, GuideInspection $guideInspection)
    {
        $guideInspection->update($request->all());

        return redirect()->route('admin.guide-inspections.index');
    }

    public function show(GuideInspection $guideInspection)
    {
        abort_if(Gate::denies('guide_inspection_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideInspection->load('inspection_unit', 'inspection_request', 'busine', 'user_id_inspector', 'position', 'occupation_type', 'expedient');

        return view('admin.guideInspections.show', compact('guideInspection'));
    }

    public function destroy(GuideInspection $guideInspection)
    {
        abort_if(Gate::denies('guide_inspection_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideInspection->delete();

        return back();
    }

    public function massDestroy(MassDestroyGuideInspectionRequest $request)
    {
        $guideInspections = GuideInspection::find(request('ids'));

        foreach ($guideInspections as $guideInspection) {
            $guideInspection->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
