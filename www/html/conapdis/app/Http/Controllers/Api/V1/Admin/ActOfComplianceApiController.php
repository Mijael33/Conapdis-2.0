<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreActOfComplianceRequest;
use App\Http\Requests\UpdateActOfComplianceRequest;
use App\Http\Resources\Admin\ActOfComplianceResource;
use App\Models\ActOfCompliance;
use App\Models\OrderingBallot;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActOfComplianceApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('act_of_compliance_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;
        
        return ActOfComplianceResource::collection(ActOfCompliance::with(['expedient', 'guide','busine','busine.user_type', 'busine.company_types', 
        'busine.economic_activity', 'busine.economic_sectors', 'busine.state', 
        'busine.country', 'busine.municipality', 'busine.parishe','guide.occupation_type'])->where('busine_id', $busine_id)->get());
    }

    public function store(StoreActOfComplianceRequest $request)
    {
        $actOfCompliance = ActOfCompliance::create($request->all());

        return (new ActOfComplianceResource($actOfCompliance))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(ActOfCompliance $actOfCompliance)
    {
        //abort_if(Gate::denies('act_of_compliance_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $actOfCompliance['orderingBallot'] = OrderingBallot::where('guide_id', $actOfCompliance->guide_id)->first();

        $actOfCompliance = new ActOfComplianceResource($actOfCompliance->load(['expedient', 'guide','busine','busine.user_type', 'busine.company_types', 'user_inspector',
                                                                                'busine.economic_activity', 'busine.economic_sectors', 'busine.state', 
                                                                                'busine.country', 'busine.municipality', 'busine.parishe','guide.occupation_type', 
                                                                                'guide.inspection_unit', 'guide.occupation_type','guide.inspection_request', 
                                                                                'guide.user_id_inspector', 'guide.user_id_inspector.position']));

        $data["actOfCompliance"]    =   $actOfCompliance;
        $data['boleta'] = OrderingBallot::where('guide_id', $actOfCompliance->guide_id)->first();
    
        
        $pdf = \PDF::loadView('admin.pdf.acta', $data);
        return $pdf->download('actaCumplimiento.pdf');

    }

    public function update(UpdateActOfComplianceRequest $request, ActOfCompliance $actOfCompliance)
    {
        $actOfCompliance->update($request->all());

        return (new ActOfComplianceResource($actOfCompliance))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(ActOfCompliance $actOfCompliance)
    {
        abort_if(Gate::denies('act_of_compliance_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $actOfCompliance->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
