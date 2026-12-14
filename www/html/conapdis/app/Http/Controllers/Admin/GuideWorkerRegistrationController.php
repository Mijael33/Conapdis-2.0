<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyGuideWorkerRegistrationRequest;
use App\Http\Requests\StoreGuideWorkerRegistrationRequest;
use App\Http\Requests\UpdateGuideWorkerRegistrationRequest;
use App\Models\GuideInspection;
use App\Models\GuideWorkerRegistration;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class GuideWorkerRegistrationController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('guide_worker_registration_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = GuideWorkerRegistration::with(['guide_inspection'])->select(sprintf('%s.*', (new GuideWorkerRegistration)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'guide_worker_registration_show';
                $editGate      = 'guide_worker_registration_edit';
                $deleteGate    = 'guide_worker_registration_delete';
                $crudRoutePart = 'guide-worker-registrations';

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
            $table->editColumn('ha_informado_conapdis', function ($row) {
                return $row->ha_informado_conapdis ? GuideWorkerRegistration::HA_INFORMADO_CONAPDIS_RADIO[$row->ha_informado_conapdis] : '';
            });
            $table->editColumn('ultimo_periodo_inf', function ($row) {
                return $row->ultimo_periodo_inf ? $row->ultimo_periodo_inf : '';
            });
            $table->editColumn('constancia_primer_sem', function ($row) {
                return $row->constancia_primer_sem ? GuideWorkerRegistration::CONSTANCIA_PRIMER_SEM_RADIO[$row->constancia_primer_sem] : '';
            });

            $table->editColumn('constancia_segundo_sem', function ($row) {
                return $row->constancia_segundo_sem ? $row->constancia_segundo_sem : '';
            });

            $table->addColumn('guide_inspection_num_guia', function ($row) {
                return $row->guide_inspection ? $row->guide_inspection->num_guia : '';
            });

            $table->rawColumns(['actions', 'placeholder', 'guide_inspection']);

            return $table->make(true);
        }

        return view('admin.guideWorkerRegistrations.index');
    }

    public function create()
    {
        abort_if(Gate::denies('guide_worker_registration_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guide_inspections = GuideInspection::pluck('num_guia', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.guideWorkerRegistrations.create', compact('guide_inspections'));
    }

    public function store(StoreGuideWorkerRegistrationRequest $request)
    {
        $guideWorkerRegistration = GuideWorkerRegistration::create($request->all());

        return redirect()->route('admin.guide-worker-registrations.index');
    }

    public function edit(GuideWorkerRegistration $guideWorkerRegistration)
    {
        abort_if(Gate::denies('guide_worker_registration_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guide_inspections = GuideInspection::pluck('num_guia', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guideWorkerRegistration->load('guide_inspection');

        return view('admin.guideWorkerRegistrations.edit', compact('guideWorkerRegistration', 'guide_inspections'));
    }

    public function update(UpdateGuideWorkerRegistrationRequest $request, GuideWorkerRegistration $guideWorkerRegistration)
    {
        $guideWorkerRegistration->update($request->all());

        return redirect()->route('admin.guide-worker-registrations.index');
    }

    public function show(GuideWorkerRegistration $guideWorkerRegistration)
    {
        abort_if(Gate::denies('guide_worker_registration_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideWorkerRegistration->load('guide_inspection');

        return view('admin.guideWorkerRegistrations.show', compact('guideWorkerRegistration'));
    }

    public function destroy(GuideWorkerRegistration $guideWorkerRegistration)
    {
        abort_if(Gate::denies('guide_worker_registration_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideWorkerRegistration->delete();

        return back();
    }

    public function massDestroy(MassDestroyGuideWorkerRegistrationRequest $request)
    {
        $guideWorkerRegistrations = GuideWorkerRegistration::find(request('ids'));

        foreach ($guideWorkerRegistrations as $guideWorkerRegistration) {
            $guideWorkerRegistration->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
