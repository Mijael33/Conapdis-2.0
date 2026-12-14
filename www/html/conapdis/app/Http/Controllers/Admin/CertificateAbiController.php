<?php

namespace App\Http\Controllers\Admin;

use DB;
use PDF;
use Auth;
use Gate;
use Mail;
use App\Models\Role;
use App\Models\User;
use App\Models\Busine;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Models\CertificateAbi;
use App\Models\GuideInspection;
use App\Helpers\Paginate;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreCertificateAbiRequest;
use App\Http\Requests\UpdateCertificateAbiRequest;
use App\Http\Requests\MassDestroyCertificateAbiRequest;

class CertificateAbiController extends Controller
{
    protected $_table = "certificate_abis";
    protected $_module = "admin/certificate-abis";
    protected $_model = CertificateAbi::class;
    protected $_title = "Certificados ABI";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $query = CertificateAbi::query();

            if (Utilities::userIsRole(['presidenta','super_admin'])) {
                $usersId = $this->getInspectors();
                $query->whereIn('user_id_inspector_id', $usersId);
            } else {
                $query->where('user_id_inspector_id', Auth::user()->id);
            }

            // Eager loading de relaciones necesarias
            $query->with(['busine', 'user_id_inspector']);

            // Búsqueda global extendida sobre columnas de empresa y fiscal (inspector)
            $paginate = Paginate::get(
                $query,
                $request,
                'certificate_abis',            // tableName
                ['busine', 'user_id_inspector'],// with
                null,                          // where
                false,                         // isBalance
                null,                          // fechas
                [                               // searchRelations
                    'busine' => [
                        'nombre',
                        'rif',
                        'correo_electronico',
                        'nombres_representante_legal',
                        'apellidos_representante_legal',
                        'correo_electronico_representante_legal'
                    ],
                    'user_id_inspector' => [
                        'username',
                        'email',
                        'first_name',
                        'last_name',
                        'cedula'
                    ]
                ]
            );

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }
   

    public function create()
    {
        abort_if(Gate::denies('certificate_abi_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $user_id_inspectors = User::pluck('first_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.certificate-abis.create', compact('busines', 'user_id_inspectors'));
    }

    public function store(StoreCertificateAbiRequest $request)
    {
        $certificateAbi = CertificateAbi::create($request->all());

        return redirect()->route('admin.certificate-abis.index');
    }

    public function edit(CertificateAbi $certificateAbi)
    {
        abort_if(Gate::denies('certificate_abi_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $user_id_inspectors = User::pluck('first_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $certificateAbi->load('busine', 'user_id_inspector');

        return view('admin.certificate-abis.edit', compact('busines', 'certificateAbi', 'user_id_inspectors'));
    }

    public function update(UpdateCertificateAbiRequest $request, CertificateAbi $certificateAbi)
    {
        $certificateAbi->update($request->all());

        return redirect()->route('admin.certificate-abis.index');
    }

    public function show(CertificateAbi $certificateAbi)
    {
        abort_if(Gate::denies('certificate_abi_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $certificateAbi->load('busine', 'user_id_inspector');

        return view('admin.certificate-abis.show', compact('certificateAbi'));
    }

    public function destroy(CertificateAbi $certificateAbi)
    {
        abort_if(Gate::denies('certificate_abi_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $certificateAbi->delete();

        return back();
    }

    public function massDestroy(MassDestroyCertificateAbiRequest $request)
    {
        $certificateAbis = CertificateAbi::find(request('ids'));

        foreach ($certificateAbis as $certificateAbi) {
            $certificateAbi->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function firmarCert(Request $request)
    {
        $certAbi = CertificateAbi::with(['busine.parishe', 'busine.municipality', 'busine.state'])->find($request->id);
        
        if(isset($certAbi->busine_id)){
            $guiaIns = GuideInspection::where('busine_id', $certAbi->busine_id)->first();
           
            if(!isset($guiaIns)){
                return 2;
            }
        
            $data["email"] = $certAbi->busine->email;
            $data["title"] = "Certificado Abi";
            $data["type"] = "certificadoAbi";
            $data["description"] = "certificadoAbi";
            $data["body"] = "Certificado Abi";
            $data["certAbi"] = $certAbi;
            $data["guiaIns"] = $guiaIns;
    
            $pdf = \PDF::loadView('admin.certificate-abis.showCert', $data);
            $pdf->download();
    
            $certAbi->status = CertificateAbi::Signed;
            $certAbi->save();
    
            return 1;
        }else{
            return 2;
        }
    }

    public function firmarCertMassive(Request $request){
        $certAbi = CertificateAbi::with(['busine.parishe', 'busine.municipality', 'busine.state'])
            ->whereIn('id', $request->ids)
            ->where('status', 'created')
            ->get();
        
        if(count($certAbi) > 0){
            foreach($certAbi as $row){
                if($row->busine_id){
                    $guiaIns = GuideInspection::where('busine_id', $row->busine_id)->first();
            
                    if(!isset($guiaIns)){
                        return;
                    }
            
                    $data["email"] = 'villegasg712@gmail.com';//$row->busine->email;
                    $data["title"] = "Certificado Abi";
                    $data["type"] = "certificadoAbi";
                    $data["description"] = "certificadoAbi";
                    $data["body"] = "Certificado Abi";
                    $data["certAbi"] = $row;
                    $data["guiaIns"] = $guiaIns;
            
                    $pdf = \PDF::loadView('admin.certificate-abis.showCert', $data);
                    $pdf->download();
            
                    $certificado = CertificateAbi::find($row->id);
                    $certificado->status = CertificateAbi::Signed;
                    $certificado->save();
                }
            }
            return 1;
        }else{
            return 2;
        }
    }

    public function showCert()
    {
        $certAbi = CertificateAbi::find(1);
        $data["email"]  = 'villegasg712@gmail.com';
        $data["title"]  = "Certificado Abi";
        $data["body"]   = "Certificado Abi";
        $data["certAbi"] = $certAbi;


        $pdf = \PDF::loadView('admin.certificate-abis.showCert', $data);
        $pdf->download();


        Mail::send('busine_mail', $data, function ($message) use ($data, $pdf) {
            $message->to($data["email"], $data["email"])
                ->subject($data["title"])
                ->attachData($pdf->output(), "Certificado.pdf");
        });

    }

    public function getInspectors()
    {

       $rol =  Role::where('slug', 'inspector')->first();
        
       return User::where('role_id', $rol->id)->pluck('id')->toArray();

       //return  DB::table('role_user')->where('role_id', $rol->id)->pluck('user_id');

    }

    public function pdfShow($id)
    {
        $certAbi = CertificateAbi::with('busine','inspector')->where('id',$id)->first();
        
        if (!$certAbi) {
            return redirect()->back()->with('error', 'El certificado no existe');
        }

        if (!$certAbi->busine) {
            return redirect()->back()->with('error', 'No existe información de la empresa asociada a este certificado');
        }

        $certAbi['guiaIns'] = GuideInspection::where('busine_id', $certAbi->busine->id)->first();
          
        return PDF::loadView('admin.pdf.certificado_abi',compact('certAbi'))->setPaper('A4', 'portrait')->stream('archivo.pdf');
    }

}
