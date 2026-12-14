<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyGuideAccessibilityReqRequest;
use App\Http\Requests\StoreGuideAccessibilityReqRequest;
use App\Http\Requests\UpdateGuideAccessibilityReqRequest;
use App\Models\GuideAccessibilityReq;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class GuideAccessibilityReqController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('guide_accessibility_req_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = GuideAccessibilityReq::query()->select(sprintf('%s.*', (new GuideAccessibilityReq)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'guide_accessibility_req_show';
                $editGate      = 'guide_accessibility_req_edit';
                $deleteGate    = 'guide_accessibility_req_delete';
                $crudRoutePart = 'guide-accessibility-reqs';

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
            $table->editColumn('aceras_salientes', function ($row) {
                return $row->aceras_salientes ? GuideAccessibilityReq::ACERAS_SALIENTES_RADIO[$row->aceras_salientes] : '';
            });
            $table->editColumn('rampas_en_aceras', function ($row) {
                return $row->rampas_en_aceras ? GuideAccessibilityReq::RAMPAS_EN_ACERAS_RADIO[$row->rampas_en_aceras] : '';
            });
            $table->editColumn('edificaciones_senales', function ($row) {
                return $row->edificaciones_senales ? GuideAccessibilityReq::EDIFICACIONES_SENALES_RADIO[$row->edificaciones_senales] : '';
            });
            $table->editColumn('simbolo_internacional_senalizacion', function ($row) {
                return $row->simbolo_internacional_senalizacion ? GuideAccessibilityReq::SIMBOLO_INTERNACIONAL_SENALIZACION_RADIO[$row->simbolo_internacional_senalizacion] : '';
            });
            $table->editColumn('estacionamientos', function ($row) {
                return $row->estacionamientos ? GuideAccessibilityReq::ESTACIONAMIENTOS_RADIO[$row->estacionamientos] : '';
            });
            $table->editColumn('acceso_planta_baja', function ($row) {
                return $row->acceso_planta_baja ? GuideAccessibilityReq::ACCESO_PLANTA_BAJA_RADIO[$row->acceso_planta_baja] : '';
            });
            $table->editColumn('acceso_pb_vertical', function ($row) {
                return $row->acceso_pb_vertical ? GuideAccessibilityReq::ACCESO_PB_VERTICAL_RADIO[$row->acceso_pb_vertical] : '';
            });
            $table->editColumn('de_los_pasillos', function ($row) {
                return $row->de_los_pasillos ? GuideAccessibilityReq::DE_LOS_PASILLOS_RADIO[$row->de_los_pasillos] : '';
            });
            $table->editColumn('de_las_escaleras', function ($row) {
                return $row->de_las_escaleras ? GuideAccessibilityReq::DE_LAS_ESCALERAS_RADIO[$row->de_las_escaleras] : '';
            });
            $table->editColumn('de_las_barandas', function ($row) {
                return $row->de_las_barandas ? GuideAccessibilityReq::DE_LAS_BARANDAS_RADIO[$row->de_las_barandas] : '';
            });
            $table->editColumn('de_las_puertas', function ($row) {
                return $row->de_las_puertas ? GuideAccessibilityReq::DE_LAS_PUERTAS_RADIO[$row->de_las_puertas] : '';
            });
            $table->editColumn('de_los_puntos_de_control', function ($row) {
                return $row->de_los_puntos_de_control ? GuideAccessibilityReq::DE_LOS_PUNTOS_DE_CONTROL_RADIO[$row->de_los_puntos_de_control] : '';
            });
            $table->editColumn('de_los_ascensores', function ($row) {
                return $row->de_los_ascensores ? GuideAccessibilityReq::DE_LOS_ASCENSORES_RADIO[$row->de_los_ascensores] : '';
            });
            $table->editColumn('de_los_servicios_sanitarios', function ($row) {
                return $row->de_los_servicios_sanitarios ? GuideAccessibilityReq::DE_LOS_SERVICIOS_SANITARIOS_RADIO[$row->de_los_servicios_sanitarios] : '';
            });
            $table->editColumn('senalizacion', function ($row) {
                return $row->senalizacion ? GuideAccessibilityReq::SENALIZACION_RADIO[$row->senalizacion] : '';
            });
            $table->editColumn('lavamanos', function ($row) {
                return $row->lavamanos ? GuideAccessibilityReq::LAVAMANOS_RADIO[$row->lavamanos] : '';
            });
            $table->editColumn('barra_de_sosten', function ($row) {
                return $row->barra_de_sosten ? GuideAccessibilityReq::BARRA_DE_SOSTEN_RADIO[$row->barra_de_sosten] : '';
            });
            $table->editColumn('accesorios_sanitarios', function ($row) {
                return $row->accesorios_sanitarios ? GuideAccessibilityReq::ACCESORIOS_SANITARIOS_RADIO[$row->accesorios_sanitarios] : '';
            });
            $table->editColumn('excusado_bano_publico', function ($row) {
                return $row->excusado_bano_publico ? GuideAccessibilityReq::EXCUSADO_BANO_PUBLICO_RADIO[$row->excusado_bano_publico] : '';
            });
            $table->editColumn('urinarios', function ($row) {
                return $row->urinarios ? GuideAccessibilityReq::URINARIOS_RADIO[$row->urinarios] : '';
            });
            $table->editColumn('duchas', function ($row) {
                return $row->duchas ? GuideAccessibilityReq::DUCHAS_RADIO[$row->duchas] : '';
            });
            $table->editColumn('altura_cerradura_ventanas', function ($row) {
                return $row->altura_cerradura_ventanas ? GuideAccessibilityReq::ALTURA_CERRADURA_VENTANAS_RADIO[$row->altura_cerradura_ventanas] : '';
            });
            $table->editColumn('tomas_electricidad', function ($row) {
                return $row->tomas_electricidad ? GuideAccessibilityReq::TOMAS_ELECTRICIDAD_RADIO[$row->tomas_electricidad] : '';
            });
            $table->editColumn('lugar_de_esparcimiento', function ($row) {
                return $row->lugar_de_esparcimiento ? GuideAccessibilityReq::LUGAR_DE_ESPARCIMIENTO_RADIO[$row->lugar_de_esparcimiento] : '';
            });
            $table->editColumn('lugares_psr', function ($row) {
                return $row->lugares_psr ? GuideAccessibilityReq::LUGARES_PSR_RADIO[$row->lugares_psr] : '';
            });

            $table->rawColumns(['actions', 'placeholder']);

            return $table->make(true);
        }

        return view('admin.guideAccessibilityReqs.index');
    }

    public function create()
    {
        abort_if(Gate::denies('guide_accessibility_req_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.guideAccessibilityReqs.create');
    }

    public function store(StoreGuideAccessibilityReqRequest $request)
    {
        $guideAccessibilityReq = GuideAccessibilityReq::create($request->all());

        return redirect()->route('admin.guide-accessibility-reqs.index');
    }

    public function edit(GuideAccessibilityReq $guideAccessibilityReq)
    {
        abort_if(Gate::denies('guide_accessibility_req_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.guideAccessibilityReqs.edit', compact('guideAccessibilityReq'));
    }

    public function update(UpdateGuideAccessibilityReqRequest $request, GuideAccessibilityReq $guideAccessibilityReq)
    {
        $guideAccessibilityReq->update($request->all());

        return redirect()->route('admin.guide-accessibility-reqs.index');
    }

    public function show(GuideAccessibilityReq $guideAccessibilityReq)
    {
        abort_if(Gate::denies('guide_accessibility_req_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.guideAccessibilityReqs.show', compact('guideAccessibilityReq'));
    }

    public function destroy(GuideAccessibilityReq $guideAccessibilityReq)
    {
        abort_if(Gate::denies('guide_accessibility_req_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideAccessibilityReq->delete();

        return back();
    }

    public function massDestroy(MassDestroyGuideAccessibilityReqRequest $request)
    {
        $guideAccessibilityReqs = GuideAccessibilityReq::find(request('ids'));

        foreach ($guideAccessibilityReqs as $guideAccessibilityReq) {
            $guideAccessibilityReq->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
