<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Busine;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use App\Models\OrderingBallot;
use App\Models\ActOfCompliance;
use App\Models\GuideInspection;
use App\Models\GuideObservation;
use Illuminate\Support\Facades\DB;
use App\Models\GuidelaborInsertion;
use App\Http\Controllers\Controller;
use App\Models\GuideAccessibilityReq;
use App\Models\GuideWorkerRegistration;
use App\Models\GuidePreferentialAttention;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreGuideInspectionRequest;
use App\Http\Requests\UpdateGuideInspectionRequest;
use App\Http\Resources\Admin\ActOfComplianceResource;
use App\Http\Resources\Admin\GuideInspectionResource;

class GuideInspectionApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('guide_inspection_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;

        return GuideInspectionResource::collection(GuideInspection::with(['inspection_unit', 'inspection_request', 'user_id_inspector', 'busine'])->where('busine_id', $busine_id)->get());
    }

    public function store(StoreGuideInspectionRequest $request)
    {
        $guideInspection = GuideInspection::create($request->all());

        return (new GuideInspectionResource($guideInspection))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(GuideInspection $guideInspection)
    {
        
        $guideInspection['guideAccessibilityReq']       = GuideAccessibilityReq::where('guide_inspection_id', $guideInspection->id)->first();
        $guideInspection['guidelaborInsertion']         = GuidelaborInsertion::where('guide_inspection_id', $guideInspection->id)->first();
        $guideInspection['guideObservation']            = GuideObservation::where('guide_inspection_id', $guideInspection->id)->first();
        $guideInspection['guidePreferentialAttention']  = GuidePreferentialAttention::where('guide_inspection_id', $guideInspection->id)->first();
        $guideInspection['guideWorkerRegistration']     = GuideWorkerRegistration::where('guide_inspection_id', $guideInspection->id)->first();
        $guideInspection['bussines']                    = Busine::with(['guideInspection','company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($guideInspection->busine_id);;

        $guideInspection->load(['inspection_unit', 'occupation_type','inspection_request', 'user_id_inspector', 'busine',
                                                                    'busine.expedient','busine.user_type', 'busine.company_types', 
                                                                    'busine.economic_activity', 'busine.economic_sectors', 'busine.state', 
                                                                    'busine.country', 'busine.municipality', 'busine.parishe',
                                                                    'user_id_inspector.role', 'user_id_inspector.position'
                                                                ]);

            
        $data["guide"]    =   $guideInspection;
    
        $pdf = \PDF::loadView('admin.pdf.guide_inspection', $data);
        return $pdf->download('guia_inspeccion.pdf');
    }

    

    public function update(UpdateGuideInspectionRequest $request, GuideInspection $guideInspection)
    {
        $guideInspection->update($request->all());

        return (new GuideInspectionResource($guideInspection))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(GuideInspection $guideInspection)
    {
        abort_if(Gate::denies('guide_inspection_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $guideInspection->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
