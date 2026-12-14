<?php

namespace App\Http\Controllers\Api\V1\Admin;

use PDF;
use Gate;
use Illuminate\Http\Request;
use App\Models\CertificateAbi;
use App\Models\GuideInspection;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreCertificateAbiRequest;
use App\Http\Requests\UpdateCertificateAbiRequest;
use App\Http\Resources\Admin\CertificateAbiResource;
use App\Http\Resources\Admin\GuideInspectionResource;

class CertificateAbiApiController extends Controller
{
    public function index()
    {
        //abort_if(Gate::denies('certificate_abi_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;
    
        return CertificateAbiResource::collection(CertificateAbi::with(['busine', 'user_id_inspector'])->where('busine_id', $busine_id)->where('status', 'signed')->get());
    }

    public function store(StoreCertificateAbiRequest $request)
    {
        $certificateAbi = CertificateAbi::create($request->all());

        return (new CertificateAbiResource($certificateAbi))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(CertificateAbi $certificateAbi)
    {
        /* $busine_id = (auth()->user()->busine->count() > 0) ? auth()->user()->busine->id : null;

        $certificateAbi = $certificateAbi->load([
                                                'busine', 
                                                'user_id_inspector',
                                                'user_id_inspector.inspection_unit',
                                                'user_id_inspector.position',
                                                'busine.user_type', 
                                                'busine.company_types', 
                                                'busine.economic_activity', 
                                                'busine.economic_sectors', 
                                                'busine.state', 
                                                'busine.country', 
                                                'busine.municipality', 
                                                'busine.parishe',
                                                'busine.expedient']);

        $certificateAbi['guide'] = new GuideInspectionResource(GuideInspection::with(['inspection_unit', 'occupation_type','inspection_request', 'user_id_inspector', 'busine','busine.expedient','busine.user_type', 'busine.company_types', 
                                                                                'busine.economic_activity', 'busine.economic_sectors', 'busine.state', 
                                                                                'busine.country', 'busine.municipality', 'busine.parishe',
                                                                                'user_id_inspector.role', 'user_id_inspector.position','expedient'
                                                                                ])->where('busine_id', $busine_id)->first());
        
        return new CertificateAbiResource( $certificateAbi ); */

        $certAbi            =   $certificateAbi;//CertificateAbi::find($request->id);
        
        if(isset($certAbi->busine_id)){

            $guiaIns            =   GuideInspection::where('busine_id', $certAbi->busine_id)->first();
           
            if(!isset($guiaIns)){
                return 2;
            }
        
            $data["email"]      =   $certAbi->busine->email;
            $data["title"]      =   "Certificado Abi";
            $data["type"]       =   "certificadoAbi";
            $data["description"]       =   "certificadoAbi";
            $data["body"]       =   "Certificado Abi";
            $data["certAbi"]    =   $certAbi;
            $data["guiaIns"]    =   $guiaIns;
        
            $pdf = \PDF::loadView('admin.pdf.certificado_abi', $data);

            return $pdf->download('certificadoABI.pdf');
    
            
           // return 1;
        }else{
            return 2;
        }
    }

    public function update(UpdateCertificateAbiRequest $request, CertificateAbi $certificateAbi)
    {
        $certificateAbi->update($request->all());

        return (new CertificateAbiResource($certificateAbi))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(CertificateAbi $certificateAbi)
    {
        abort_if(Gate::denies('certificate_abi_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $certificateAbi->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
