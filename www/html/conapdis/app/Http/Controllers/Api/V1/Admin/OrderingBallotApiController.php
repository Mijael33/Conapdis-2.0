<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Busine;
use Illuminate\Http\Request;
use App\Models\OrderingBallot;
use App\Models\GuideObservation;
use App\Models\GuidelaborInsertion;
use App\Http\Controllers\Controller;
use App\Models\GuideAccessibilityReq;
use App\Models\GuideWorkerRegistration;
use App\Models\OrderingAccessibilities;
use App\Models\GuidePreferentialAttention;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreOrderingBallotRequest;
use App\Http\Requests\UpdateOrderingBallotRequest;
use App\Http\Resources\Admin\OrderingBallotResource;
use App\Http\Resources\Admin\GuideInspectionResource;
use App\Models\GuideInspection;

class OrderingBallotApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('ordering_ballot_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;

        return OrderingBallotResource::collection(OrderingBallot::with(['expedient', 'guide','busine'])->where('busine_id', $busine_id)->get());
    }

    public function store(StoreOrderingBallotRequest $request)
    {
        $orderingBallot = OrderingBallot::create($request->all());

        return (new OrderingBallotResource($orderingBallot))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(OrderingBallot $orderingBallot)
    {
        //abort_if(Gate::denies('ordering_ballot_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        /* $orderingBallot['guideAccessibilityReq']       = GuideAccessibilityReq::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guidelaborInsertion']         = GuidelaborInsertion::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guideObservation']            = GuideObservation::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guidePreferentialAttention']  = GuidePreferentialAttention::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guideWorkerRegistration']     = GuideWorkerRegistration::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['orderingAccessibilities']     = OrderingAccessibilities::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        
        return new OrderingBallotResource(); */

        //$orderingBallot = OrderingBallot::with('inspector')->where('id',$id)->first();


       /*  $orderingBallot->load(['guide', 'busine','guide.inspection_unit', 'guide.occupation_type','guide.inspection_request', 'guide.user_id_inspector',
                                                                    'busine.expedient','busine.user_type', 'busine.company_types', 
                                                                    'busine.economic_activity', 'busine.economic_sectors', 'busine.state', 
                                                                    'busine.country', 'busine.municipality', 'busine.parishe',
                                                                    'guide.user_id_inspector.position', 'user_id_inspector'
                                                                ]); */

        $orderingBallot['guideInspection']             = GuideInspection::with('inspection_request')->find($orderingBallot->guide_id);
        $orderingBallot['guideAccessibilityReq']       = \DB::table('ordering_accessibilities as toa')->where('toa.guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guidelaborInsertion']         = GuidelaborInsertion::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guideObservation']            = GuideObservation::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guidePreferentialAttention']  = GuidePreferentialAttention::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guideWorkerRegistration']     = GuideWorkerRegistration::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['bussines']                    = Busine::with(['guideInspection','company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($orderingBallot->busine_id);
            
        //return PDF::loadView('admin.pdf.ordering_ballot',compact('orderingBallot'))->stream('archivo.pdf');
       
        $data["orderingBallot"]    =   $orderingBallot;
        
    
        $pdf = \PDF::loadView('admin.pdf.ordering_ballot', $data);
        return $pdf->download('boletaOrdenamiento.pdf');

    }

    public function update(UpdateOrderingBallotRequest $request, OrderingBallot $orderingBallot)
    {
        $orderingBallot->update($request->all());

        return (new OrderingBallotResource($orderingBallot))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(OrderingBallot $orderingBallot)
    {
        abort_if(Gate::denies('ordering_ballot_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $orderingBallot->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
