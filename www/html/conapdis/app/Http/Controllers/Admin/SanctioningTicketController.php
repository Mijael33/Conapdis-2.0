<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SanctioningTicket;
use App\Models\SanctioningTicketArticle;
use App\Models\PositionRepresentativeLegal;
use App\Models\GuidelaborInsertion;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Response;


class SanctioningTicketController extends Controller
{
    
    protected $_table = "sanctioning_tickets";
    protected $_module = "admin/sanctioning-tickets";
    protected $_model = SanctioningTicket::class;
    protected $_title = "Boletas Sancionatorias";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            // Permitir filtrar por ticket_type desde la request
            $ticketType = $request->get('ticket_type', 'boleta 1');
            $query = $this->_model::where('ticket_type', $ticketType);
            // Añadir búsqueda global sobre columnas de las relaciones empresa y fiscal (fosUser)
            // usando el parámetro searchRelations del helper Paginate.
            $paginate = Paginate::get(
                $query,
                $request,
                $this->_table,
                ['empresa', 'fosUser'], // with
                null,                   // where
                false,                  // isBalance
                null,                   // fechas
                [                       // searchRelations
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
        // Retornar solo el slug del rol del usuario autenticado a la vista
        $authUser = Auth::user();
        $roleSlug = null;
        if ($authUser) {
            try {
                $role = null;
                if (method_exists($authUser, 'role')) {
                    $role = $authUser->role()->first();
                } elseif (isset($authUser->role_id)) {
                    $role = Role::find($authUser->role_id);
                }
                if ($role) {
                    $roleSlug = $role->slug ?? ($role->name ? Str::slug($role->name) : null);
                }
            } catch (\Throwable $e) {
                $roleSlug = null;
            }
        }

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('roleSlug'));
    }

    public function create()
    {        
        $sanctioningTicket = new $this->_model();
        $relatedData = $this->getRelatedData($sanctioningTicket);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('sanctioningTicket', 'relatedData'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(SanctioningTicket::$rules);

        try {
            $sanctioningTicket = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $sanctioningTicket = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('sanctioningTicket'));
    }

    
    public function edit($id)
    {
        $sanctioningTicket = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($sanctioningTicket);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('sanctioningTicket','relatedData'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(SanctioningTicket::$rules);

        try {
            $all = $request->all();
            $sanctioningTicket = $this->_model::find($id)->fill($all);

            $sanctioningTicket->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $sanctioningTicket = $this->_model::findOrFail($id)->delete();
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

    public function pdfShowBallot1($id)
    {
        $data = $this->_model::with('empresa','fosUser')->find($id);
    
        $total = GuidelaborInsertion::where('guide_inspection_id', $data->guide_inspection_id)->first();
    
        $rolePresidenta = Role::where('slug', 'presidenta')->first();
        
        $user = User::where('role_id', $rolePresidenta->id)->first();

        $cargos = PositionRepresentativeLegal::all();
        
        return PDF::loadView('admin.pdf.boleta_sancionatoria_1',compact('data', 'user','cargos'))->setPaper('A4', 'portrait')->stream('boleta1.pdf');
    }
    public function pdfShowBallot2($id)
    {
        $data = $this->_model::with('empresa','fosUser')->find($id);
      
        $datadetail = SanctioningTicketArticle::where('sanctioning_ticket_id', $id)->get();

        $rolePresidenta = Role::where('slug', 'presidenta')->first();

        $user = User::where('role_id', $rolePresidenta->id)->first();
        $cargos = PositionRepresentativeLegal::all();

        return PDF::loadView('admin.pdf.boleta_sancionatoria_2',compact('data','user','datadetail','cargos'))->setPaper('A4', 'portrait')->stream('boleta2.pdf');
    }

    public function cancelar(Request $request, $id)
    {

       // dd($request->all(),$id);
        try {
            $ticket = $this->_model::findOrFail($id);
            $ticket->status = 'annulled';
            $ticket->description_approval = $request->descripcion; // Asegúrate de tener este campo en la tabla
            $ticket->save();

            // Enviar correo (ajusta los parámetros según tu lógica)
            //Mail::to($ticket->fosUser->email ?? '')->send(new \App\Mail\BoletaAprobadaMail($ticket));

            return response()->json(['success' => true, 'mensaje' => 'Boleta Cancelada con éxito.']);
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json(['success' => false, 'message' => "Error ($logId): " . $e->getMessage()], 500);
        }
    }

    public function aprobar(Request $request, $id)
    {
        $data = $this->_model::with('empresa','fosUser')->find($id);

        $datadetail = SanctioningTicketArticle::where('sanctioning_ticket_id', $id)->get();

        $rolePresidenta = Role::where('slug', 'presidenta')->first();

        $user = User::where('role_id', $rolePresidenta->id)->first();
        try {
            $ticket = $this->_model::findOrFail($id);
            $ticket->status = 'approved';
            $ticket->save();

            // Enviar el correo electrónico con el PDF de la boleta adjunto a la empresa
            $pdf = Pdf::loadView('admin.pdf.boleta_sancionatoria_2', compact('data','user','datadetail','rolePresidenta'))->output();

            Mail::send('admin.mail.bodyemailboleta', compact('data'), function ($message) use ($pdf,$data) {
                $message->to($data['empresa']->correo_electronico_representante_legal)->subject('BOLETA SANCIONATORIA');
                $message->attachData($pdf, 'Boleta.pdf', ['mime' => 'application/pdf']);
            }); 
            //end codigo de envio de correo electronico a la empresa

            return response()->json(['success' => true, 'mensaje' => 'Boleta aprobada y correo enviado.']);
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json(['success' => false, 'mensaje' => "Error ($logId): " . $e->getMessage()], 500);
        }
    }
}
