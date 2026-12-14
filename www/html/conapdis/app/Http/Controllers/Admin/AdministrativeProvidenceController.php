<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Busine;
use App\Models\DocumentRequirement;
use App\Models\CompanyNotification;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\AdministrativeProvidence;
use Symfony\Component\HttpFoundation\Response;


class AdministrativeProvidenceController extends Controller
{
    
    protected $_table = "administrative_providence";
    protected $_module = "admin/administrative-providences";
    protected $_model = AdministrativeProvidence::class;
    protected $_title = "Providencias Administrativas";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        $user = Auth::user();

    /* $roleuser = \App\Helpers\Utilities::userIsRole(['super_admin','presidenta','coord_nac_fiscalizacion'], $user) ? 'presidenta' : 'super_admin'; */ 

    // Obtener el rol del usuario conectado y exponer su slug (o name) a la vista
    $role = Utilities::roleConect();
    $roleuser = $role ? ($role->slug ?? $role->name ?? '') : '';

        if (\request()->ajax()) {
            
            // Se agrega soporte de búsqueda en columnas de las relaciones 'user' y 'busine'
            // aprovechando el parámetro $searchRelations del helper Paginate.
            // Campos seleccionados priorizan identificación de la providencia: correlativo, usuario y empresa.
            $paginate = Paginate::get(
                $this->_model,
                $request,
                $this->_table,
                ['user','busine'],     // with relaciones
                null,                  // where adicional
                false,                 // isBalance
                null,                  // fechas
                [                      // searchRelations
                    'user' => [
                        'username',
                        'email',
                        'first_name',
                        'last_name',
                        'cedula'
                    ],
                    'busine' => [
                        'nombre',
                        'rif',
                        'correo_electronico',
                        'nombres_representante_legal',
                        'apellidos_representante_legal',
                        'correo_electronico_representante_legal'
                    ]
                ]
            );
            
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('roleuser'));
        
        
    }

   
    public function create()
    {        
        $administrativeProvidence = new $this->_model();
        $relatedData = $this->getRelatedData($administrativeProvidence);
        
        // Extraer las variables del array relatedData para que estén disponibles individualmente en la vista
        $users = $relatedData['users'] ?? collect([]);
        $busines = $relatedData['busines'] ?? collect([]);
        
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('administrativeProvidence', 'relatedData', 'users', 'busines'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(AdministrativeProvidence::$rules);

        try {
            $administrativeProvidence = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $administrativeProvidence = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('administrativeProvidence'));
    }

    
    public function edit($id)
    {
        $administrativeProvidence = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($administrativeProvidence);
        
        // Extraer las variables del array relatedData para que estén disponibles individualmente en la vista
        $users = $relatedData['users'] ?? collect([]);
        $busines = $relatedData['busines'] ?? collect([]);
        
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('administrativeProvidence','relatedData', 'users', 'busines'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(AdministrativeProvidence::$rules);

        try {
            $all = $request->all();
            $administrativeProvidence = $this->_model::find($id)->fill($all);

            $administrativeProvidence->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $administrativeProvidence = $this->_model::findOrFail($id)->delete();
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

    public function approvedProveidences(Request $request)
    {
        $administrativeProvidence = $this->_model::findOrFail($request->id);

        $administrativeProvidence->status = 1; // Cambiar el estado a aprobado
        $administrativeProvidence->save();

        $user = User::find($administrativeProvidence->user_id);
        $busine = Busine::with('position')->find($administrativeProvidence->busine_id);
         // Obtener el correlativo incrementable
        $lastProvidence = $this->_model::orderBy('correlativo', 'desc')->first();
        $correlativo_num = $lastProvidence ? ($lastProvidence->correlativo + 1) : 1;
        // Formatear correlativo con ceros a la izquierda (mínimo 3 dígitos)
        $correlativo = str_pad($correlativo_num, 3, '0', STR_PAD_LEFT);

         // Fecha actual en formato "09 DE Junio DE 2025"
        $fecha_actual = Carbon::now()->locale('es')->isoFormat('DD [DE] MMMM [DE] YYYY');
        $data = [];
        $data['user'] = $user;
        $data['busine'] = $busine;
        $data['fecha_actual'] = mb_strtoupper($fecha_actual, 'UTF-8');
        $data['correlativo'] = $correlativo;
        $data['administrativeProvidence'] = $administrativeProvidence;
    // Flag para saber si se envió el correo a la empresa y aplicar espera antes del envío al fiscal
    $sentCompanyEmail = false;
      
        // Enviar el correo electrónico con el PDF adjunto a la empresa (solo si existe $data y $data['busine'])
        if (!empty($data) && !empty($data['busine']) && !empty($data['busine']->correo_electronico_representante_legal)) {
            $pdf = Pdf::loadView('admin.mail.providencia', compact('data'))->output();
           
            Mail::send('admin.mail.bodyemail', compact('data'), function ($message) use ($pdf,$data) {
                $message->to($data['busine']->correo_electronico_representante_legal)->subject('Providencia Administrativa');
                $message->attachData($pdf, 'Providencia.pdf', ['mime' => 'application/pdf']);
            });
            $sentCompanyEmail = true; // Se envió el correo a la empresa
        }
        //end codigo de envio de correo electronico a la empresa

        // Enviar el correo electrónico con el PDF adjunto al fiscal (solo si existe $user y su email)
        if (!empty($user) && !empty($user->email)) {
            // Esperar 20 segundos sólo si se envió previamente el correo a la empresa
            if ($sentCompanyEmail) {
                sleep(20); // Retraso intencional
            }
            $pdf = Pdf::loadView('admin.mail.providencia', compact('data'))->output();

            Mail::send('admin.mail.bodyemail', compact('data'), function ($message) use ($pdf,$data,$user) {
                $message->to($user->email)->subject('Providencia Administrativa');
                $message->attachData($pdf, 'Providencia.pdf', ['mime' => 'application/pdf']);
            });
        }

        /* codigo para enviar la notificación a la empresa */
        $notificationbusine = CompanyNotification::create([
            'empresa_id' => $busine->id,
            'user_id_fiscal' => $user->id,
        ]);

        // Validar que el registro se creó correctamente antes de seguir
        if (! $notificationbusine || ! isset($notificationbusine->id)) {
            $e = new \Exception('CompanyNotification not created');
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'No se pudo crear el registro de notificación. (' . $logId . ')'
            ], 500);
        }

        $data["document_requeriments"]  =  DocumentRequirement::where('is_active', 1)->where('visibility_in', 2)->get();
           if (!empty($data) && !empty($data['busine']) && !empty($data['busine']->correo_electronico_representante_legal)) {
        $pdfnotif = Pdf::loadView('admin.mail.notificaciones_empresas', compact('data', 'notificationbusine'))->output();
        // Aseguramos que $pdf esté disponible en la clausura
        Mail::send('admin.mail.bodyemailnotification', compact('data'), function ($message) use ($data, $request, $pdfnotif) {
            $message->to($data['busine']->correo_electronico_representante_legal)->subject('Notificación');
            $message->attachData($pdfnotif, 'Notificación.pdf', ['mime' => 'application/pdf']);
        });
         }
        //estas lineas se usaran para actualizar el campo is_notify a 1 que indica que ya fue notificada
         $busine->is_notify = 1;
         $busine->save();
     
        //end codigo de envio de correo electronico al fiscal
        
        return response()->json([
            'success' => true,
            'message' => 'Providencia aprobada correctamente.',
            'data' => $administrativeProvidence
        ]);
    }

    public function pdfShow($id)
    {
        $administrativeProvidence = $this->_model::findOrFail($id);
        $user = User::find($administrativeProvidence->user_id);
        $busine = Busine::with('position')->find($administrativeProvidence->busine_id);

        // Obtener el correlativo incrementable
        $lastProvidence = $this->_model::orderBy('correlativo', 'desc')->first();
        $correlativo_num = $lastProvidence ? ($lastProvidence->correlativo + 1) : 1;
        // Formatear correlativo con ceros a la izquierda (mínimo 3 dígitos)
        $correlativo = str_pad($correlativo_num, 3, '0', STR_PAD_LEFT);

        // Fecha actual en formato "09 DE Junio DE 2025"
        $fecha_actual = Carbon::now()->locale('es')->isoFormat('DD [DE] MMMM [DE] YYYY');
        
        $data = [];
        $data['user'] = $user;
        $data['busine'] = $busine;
        $data['fecha_actual'] = mb_strtoupper($fecha_actual, 'UTF-8');
        $data['correlativo'] = $correlativo;

        // Generar el PDF
        $pdf = Pdf::loadView('admin.mail.providencia', compact('data'));

        return $pdf->stream('providencia.pdf');
    }

    
    
}
