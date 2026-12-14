<?php

namespace App\Http\Controllers\Admin;

use App\Models\CompanyNotification;
use App\Models\DocumentRequirement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Helpers\Helpers;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class CompanyNotificationController extends Controller
{
    
    protected $_table = "company_notifications";
    protected $_module = "admin/companynotification";
    protected $_model = CompanyNotification::class;
    protected $_title = "Notificaciones de Empresa";
    protected $_ERROR_MSG = "Error al procesar la solicitud";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            
            // Se agrega soporte de búsqueda en columnas de las relaciones 'empresa' y 'fosUser'
            // usando el parámetro $searchRelations del helper Paginate.
            // Esto permite que el término global de DataTables coincida tanto con campos
            // propios de company_notifications como con los de las entidades relacionadas.
            $paginate = Paginate::get(
                $this->_model,
                $request,
                $this->_table,
                ['empresa', 'fosUser'],        // with
                null,                          // where adicional
                false,                         // isBalance
                null,                          // fechas
                [                               // searchRelations
                    'empresa' => [
                        'nombre',
                        'rif',
                        'correo_electronico',
                        'nombres_representante_legal',
                        'apellidos_representante_legal',
                        'correo_electronico_representante_legal'
                    ],
                    'fosUser' => [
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
        $companyNotification = new $this->_model();
        $relatedData = $this->getRelatedData($companyNotification);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('companyNotification', 'relatedData'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(CompanyNotification::$rules);

        try {
            $companyNotification = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $companyNotification = $this->_model::with(['empresa','fosUser'])->findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('companyNotification'));
    }

    
    public function edit($id)
    {
        $companyNotification = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($companyNotification);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('companyNotification','relatedData'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(CompanyNotification::$rules);

        try {
            $all = $request->all();
            $companyNotification = $this->_model::find($id)->fill($all);

            $companyNotification->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $companyNotification = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    protected function getRelatedData($model)
    {
        $relatedData = [];
        foreach ($model->getFillable() as $column) {
            if (Str::endsWith($column, '_id')) {
                $relationName = Str::before($column, '_id');
                $relatedModelClass = 'App\\Models\\' . Str::studly($relationName);
                if (class_exists($relatedModelClass)) {
                     $relatedData[Str::plural($relationName)] = $relatedModelClass::all();
                }
            }
        }
        return $relatedData;
    }
    public function pdfShow($id)
    {
        $notificationbusine = $this->_model::with(['empresa','fosUser'])->findOrFail($id);
        $documentos =  DocumentRequirement::where('is_active', 1)->where('visibility_in', 2)->get();
      
        // Preparar la estructura solicitada: $data['busine']
        // "empresa" es la relación que apunta a la entidad de la empresa/negocio
        $data = [
            'busine' => $notificationbusine->empresa,   // estructura requerida por la vista
            'document_requeriments' => $documentos,
        ];

        $pdf = PDF::loadView('admin.mail.notificaciones_empresas', compact('data', 'notificationbusine'));
        return $pdf->setPaper('a4', 'portrait')->stream('notificacion_empresa_'.$notificationbusine->id.'.pdf');
    }

    
    
}
