<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use Mail;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Busine;
use App\Models\Period;
use App\Models\Position;
use App\Models\Expedient;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Models\InspeccionUnit;
use App\Models\OccupationType;
use App\Models\OrderingBallot;
use App\Models\ActOfCompliance;
use App\Models\GuideInspection;
use App\Models\SanctioningTicket;
use App\Models\GuideObservation;
use App\Models\InspectionRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\GuidelaborInsertion;
use App\Http\Controllers\Controller;
use App\Mail\SendBoletaOrdenamiento;
use Illuminate\Support\Facades\Auth;
use App\Models\GuideAccessibilityReq;
use App\Models\OrderingBallotsDetail;
use App\Models\GuideWorkerRegistration;
use Illuminate\Support\Facades\Session;
use App\Models\SanctioningTicketArticle;
use App\Models\GuidePreferentialAttention;
use App\Http\Resources\Admin\BusineResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreGuiaInspectionRequest;
use App\Models\ConsultancyCase; // <-- Agrega este use

class BuildingInspectionsController extends Controller
{
    protected $_table = "empresas";
    protected $_module = "admin/building-inspections";
    protected $_model = Busine::class;
    protected $_title = "Guía de Inspección";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            if (Utilities::roleConect()->slug == 'inspector') {
                // Para inspectores, filtrar por empresas asignadas
                $paginate = Paginate::get(
                    $this->_model,
                    $request,
                    $this->_table,
                    ['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'actOf', 'ballot', 'guideInspection'],
                    function ($query) {
                        return $query->whereIn('id', Utilities::busineForInspectorAsigned())
                            ->where('status_id', 1)
                            ->orderBy('id', 'desc');
                    }
                );
            } else {

                // Para otros roles, mostrar todos los registros
                $paginate = Paginate::get(
                    $this->_model,
                    $request,
                    $this->_table,
                    ['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'actOf', 'ballot', 'guideInspection'],
                    function ($query) {
                        return $query->where('status_id', 1)
                            ->orderBy('id', 'desc');
                    }
                );
            }

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }


    public function show($id)
    {
        // Eliminar variables de sesión si existen
        foreach(['art48','art49','art54','incumplimiento','decla','new_inspection'] as $sessionKey) {
            if (Session::has($sessionKey)) {
                Session::forget($sessionKey);
                \Log::info('Session forget: ' . $sessionKey);
            }
        }
    
        // Eliminar variables de sesión si existen
        $sessionVars = ['art48','art49','art54','incumplimiento','decla','new_inspection'];
        foreach ($sessionVars as $sessionKey) {
            if (Session::has($sessionKey)) {
                Session::forget($sessionKey);
                \Log::info('Session forget: ' . $sessionKey);
            }
        }
        $busine     = Busine::with(['company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($id);
     
        $user       = User::where('empresa_id', $busine->id)->first();
        $periods    = Period::all();

        $inspectionReq      =   InspectionRequest::where('bussine_id', $id)->first();
 
        $expedient          =   ($busine) ? $busine->expedient : null;
     
        $inspectionUnit     =   InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $positions          =   Position::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $occupation_types   =   OccupationType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guiaInspection     =   GuideInspection::where('busine_id', $id)->first();

        $certificateAbi = null;
        try {
            $certificateAbi = CertificateAbi::where('busine_id', $id)->first();
        } catch (\Exception $e) {
            \Log::error('Error obteniendo CertificateAbi: ' . $e->getMessage());
            $certificateAbi = null;
        }

        $id_guide           =   '';

        if (isset($guiaInspection)) {
            $view               =   'admin.building-inspections.edit';

            $num_guia           =   $guiaInspection->num_guia;

            $id_guide           =   $guiaInspection->id;

            $dynamicTabs = GuideInspection::where('parent_id',$id_guide)->get();

            $guideLaborInsertion = GuidelaborInsertion::where('guide_inspection_id', $id_guide)->first();

            $guidePreferencialAtention = GuidePreferentialAttention::where('guide_inspection_id', $id_guide)->first();

            $guiderWorkerRegistration = GuideWorkerRegistration::where('guide_inspection_id', $id_guide)->first();
        

            $guideEdificaciones = GuideAccessibilityReq::where('guide_inspection_id', $id_guide)->first();

            $declaraciones = Declaracione::with('empresa')->where('empresa_id', $busine->id)->get();

            if ($declaraciones->isEmpty()) {
                $this->decla = true; // Si no hay declaraciones, marcar como incumplimiento
                Session::put('decla', true);
            } else {
                $this->decla = false; // Si hay declaraciones, no hay incumplimiento
                Session::put('decla', false);
            }
         
        
        } else {

            $view               =   'admin.building-inspections.create';

            $num_guia = $this->numGuia();

            $dynamicTabs = [];

            $declaraciones = Declaracione::with('empresa')->where('empresa_id', $busine->id)->get();

            if ($declaraciones->isEmpty()) {
                $this->decla = true; // Si no hay declaraciones, marcar como incumplimiento
                Session::put('decla', true);
            } else {
                $this->decla = false; // Si hay declaraciones, no hay incumplimiento
                Session::put('decla', false);
            }
        }

        return view($view, compact(
            'positions',
            'periods',
            'occupation_types',
            'inspectionReq',
            'num_guia',
            'expedient',
            'busine',
            'inspectionUnit',
            'id_guide',
            'inspection_unit',
            'guiaInspection',
            'dynamicTabs',
            'guideLaborInsertion',
            'guidePreferencialAtention',
            'guiderWorkerRegistration',
            'guideEdificaciones',
            'declaraciones',
            'certificateAbi',
        ));
    }

    public function storeGuia(Request $request)
    {
        $data = ['inspection_unit_id' => $request->inspections_unit_id];

        return response()->json([
            'data'    => $data,
            'success' => true,
            'message' => 'Registro Procesado con Éxito'
        ]);
    }

    public function storeAdministrado(Request $request)
    {
        $isNew = $request->id == null;
        $message = $isNew ? 'Registro Procesado con Éxito' : 'Registro Actualizado con Éxito';
        $consultoriaLegal = false;

        if ($isNew) {
       
            $data = GuideInspection::create([
                'num_guia'                      => $request->num_guia,
                'nomenclature'                  => $request->nomenclature,
                'date_inspection'               => date('Y-m-d'),
                'inspection_unit_id'            => $request->inspection_unit_id,
                'inspection_request_id'         => $request->inspection_request_id,
                'busine_id'                     => $request->busine_id,
                'user_id'                       => $request->user_id,
                'name_admin_designe'            => $request->name_admin_designe,
                'last_name_admin_designe'       => $request->last_name_admin_designe,
                'identity_card_admin'           => $request->identity_card_admin,
                'position_id'                   => $request->position_id,
                'phone_admin'                   => $request->phone_admin,
                'email_admin'                   => $request->email_admin,
                'occupation_type_id'            => $request->occupation_type_id,
                'people_disabilities'           => $request->people_disabilities,
                'type_inspection'               => ($request->type_inspection) ? $request->type_inspection : 'inicial',
                'parent_id'                     => ($request->parent_id) ? $request->parent_id : null
            ]);

            GuidelaborInsertion::create([
                'ejecutivos'                    =>          $request->ejecutivos,
                'empleados'                     =>          $request->empleados,
                'obreros'                       =>          $request->obreros,
                'total_nomina'                  =>          $request->total_nomina,
                'guide_inspection_id'           =>          $data->id,
                'de_20_a_39'                    =>          $request->de_20_a_39,
                'de_40_a_59'                    =>          $request->de_40_a_59,
                'de_60_a_79'                    =>          $request->de_60_a_79,
                'de_80_a_99'                    =>          $request->de_80_a_99,
                'de_100_a_119'                  =>          $request->de_100_a_119,
                'supera_num_119'                =>          $request->supera_num_119,
            ]);

            $boletaCreada = $this->validarCumplimiento($request, $data);
            $message = 'Registro Procesado con Éxito';

            if ($boletaCreada) {
                $message .= ' - Se ha aplicado la boleta Sancionatoria # 1 por Incumplimiento';
            }
        } else {
       
            $data = GuideInspection::find($request->id);
            $data->update($request->all());

            $data2 = GuidelaborInsertion::where('guide_inspection_id', $request->id)->first();
            $data2->update($request->all());

            $message = 'Registro Actualizado con Éxito';
        }

        return response()->json([
            'data'    => $data,
            'success' => true,
            'message' => $message,
            'boleta_creada' => $boletaCreada ?? false
        ]);
    }

    private function validarCumplimiento($request, $data)
    {
        $incumplimiento = null; // Inicializamos la variable de incumplimiento
        $boletaCreada = false; // Nueva variable para rastrear si se creó una boleta

        if ($request->total_nomina >= 20 && $request->total_nomina <= 39) {
            if ($request->de_20_a_39 != 'si') {
                Session::put('incumplimiento', true);
                \Log::info('Session set: incumplimiento', ['incumplimiento1' => Session::get('incumplimiento')]);
            }
        } elseif ($request->total_nomina >= 40 && $request->total_nomina <= 59) {
            if ($request->de_40_a_59 != 'si') {
                Session::put('incumplimiento', true);
                \Log::info('Session set: incumplimiento', ['incumplimiento2' => Session::get('incumplimiento')]);
            }
        } elseif ($request->total_nomina >= 60 && $request->total_nomina <= 79) {
            if ($request->de_60_a_79 != 'si') {
                Session::put('incumplimiento', true);
                \Log::info('Session set: incumplimiento', ['incumplimiento3' => Session::get('incumplimiento')]);
            }
        } elseif ($request->total_nomina >= 80 && $request->total_nomina <= 99) {
            if ($request->de_80_a_99 != 'si') {
                Session::put('incumplimiento', true);
                \Log::info('Session set: incumplimiento', ['incumplimiento4' => Session::get('incumplimiento')]);
            }
        } elseif ($request->total_nomina >= 100 && $request->total_nomina <= 119) {
            if ($request->de_100_a_119 != 'si') {
                Session::put('incumplimiento', true);
                \Log::info('Session set: incumplimiento', ['incumplimiento5' => Session::get('incumplimiento')]);
            }
        }
   
        if (Session::get('incumplimiento') || Session::get('decla')) {
            
            $existBallot = SanctioningTicket::where('busine_id', $request->busine_id)
                        ->where('guide_inspection_id', $data->id)
                        ->where('ticket_type', 'boleta 1')
                        ->first();
      
            if(!$existBallot){  
                $boleta = new SanctioningTicket();
                $boleta->user_id = $request->user_id;
                $boleta->busine_id = $request->busine_id;
                $boleta->guide_inspection_id = $data->id;
                $boleta->current_date = date('Y-m-d');
                $boleta->ticket_type = 'boleta 1';
                $boleta->art_32 = 'si';
                $boleta->art_33 = 'si';
                $boleta->art_36 = 'si';
                $boleta->save();
                $boletaCreada = true;

                 // Insertar en PendingPayment
                \App\Models\PendingPayment::create([
                    'busine_id'    => $request->busine_id,
                    'payable_type' => 'App\\Models\\SanctioningTicket',
                    'payable_id'   => $boleta->id,
                    'module_id'    => 4,
                    'description'  => 'Registro único de empresa',
                    'amount'       => '1000',
                    'status'       => 'pending',
                ]);
                $data = SanctioningTicket::with('empresa','fosUser')->find($boleta->id);

                $total = GuidelaborInsertion::where('guide_inspection_id', $data->guide_inspection_id)->first();

                $totalnomina = $total ? $total->total_nomina : 0;
                $sancion = null;

                // Enviar el correo electrónico con el PDF de la boleta adjunto a la empresa
                $pdf = Pdf::loadView('admin.pdf.boleta_sancionatoria_1', compact('data','totalnomina','sancion'))->output();

                Mail::send('admin.mail.bodyemailboleta', compact('data'), function ($message) use ($pdf,$data) {
                    $message->to($data['empresa']->correo_electronico_representante_legal)->subject('BOLETA SANCIONATORIA');
                    $message->attachData($pdf, 'Boleta.pdf', ['mime' => 'application/pdf']);
                });
                //end codigo de envio de correo electronico a la empresa
            }
            //aqui se guaradará el registro de la boleta aplicada
          

            $countBallots = SanctioningTicket::where('busine_id', $request->busine_id)
            ->where('ticket_type', 'boleta 1')
            ->count();
  
            // NUEVO: Si ya existen 3 boletas, pasar a consultoría
            if ($countBallots == 3) {
                $consultancy = new ConsultancyCase();
                $consultancy->busine_id = $request->busine_id;
                $consultancy->guide_inspection_id = $data->id;
                $consultancy->user_id = $request->user_id;
                $consultancy->status = 'pendiente';
                $consultancy->observations = 'Caso remitido a consultoría por 3 boletas sancionatorias.';
                $consultancy->save();
                if ($consultoriaLegal !== null) {
                    $consultoriaLegal = true;
                }
            }
        }

        return $boletaCreada; // Retornamos si se creó una boleta
    }

    public function storeAtencion(Request $request)
    {

        $campos = [
            'pleno_acceso',
            'buen_trato',
            'debida_informacion',
            'agilidad_en_los_tramites',
        ];

        foreach ($campos as $campo) {
            if (!isset($request->$campo)) {
                Session::put('art48', true);
                \Log::info('Session set: art48', ['art48' => Session::get('art48')]);
                break; // Si encontramos un incumplimiento, no es necesario seguir verificando
            }
        }

        if ($request->id == null) {

            $data = GuidePreferentialAttention::create([
                'pleno_acceso'                      => (isset($request->pleno_acceso)) ? 1 : 0,
                'buen_trato'                        => (isset($request->buen_trato)) ? 1 : 0,
                'debida_informacion'                => (isset($request->debida_informacion)) ? 1 : 0,
                'agilidad_en_los_tramites'          => (isset($request->agilidad_en_los_tramites)) ? 1 : 0,
                'guide_inspection_id'               => $request->guide_inspection_id,
            ]);

            return response()->json([
                'data'    => $data,
                'success' => true,
                'message' => 'Registro Procesado con Éxito'
            ]);
        } else {

            $data = GuidePreferentialAttention::find($request->id);
            $data->pleno_acceso                      =          (isset($request->pleno_acceso)) ? 1 : 0;
            $data->buen_trato                        =          (isset($request->buen_trato)) ? 1 : 0;
            $data->debida_informacion                =          (isset($request->debida_informacion)) ? 1 : 0;
            $data->agilidad_en_los_tramites          =          (isset($request->agilidad_en_los_tramites)) ? 1 : 0;
            $data->save();

            return response()->json([
                'data'    => $data,
                'success' => true,
                'message' => 'Registro Actualizado con Éxito'
            ]);
        }
    }

    public function storeRegTrabajador(Request $request)
    {

        if ($request->id == null) {

            $data = GuideWorkerRegistration::create([
                'ha_informado_conapdis'                         =>  $request->ha_informado_conapdis,
                'ultimo_periodo_inf'                            => ($request->ultimo_periodo_inf) ? $request->ultimo_periodo_inf : '',
                'constancia_primer_sem'                         => ($request->constancia_primer_sem) ? $request->constancia_primer_sem : '',
                'date_primer_sem'                               => ($request->date_primer_sem) ? $request->date_primer_sem : '', //date("Y-m-d")
                'constancia_segundo_sem'                        => ($request->constancia_segundo_sem) ? $request->constancia_segundo_sem : '',
                'date_segundo_sem'                              => ($request->date_segundo_sem) ? $request->date_segundo_sem : '',
                'guide_inspection_id'                           => ($request->guide_inspection_id) ? $request->guide_inspection_id : '',
                'periodo_id'                                    => ($request->periodo_id) ? $request->periodo_id : '',
            ]);

            return response()->json([
                'data'    => $data,
                'success' => true,
                'message' => 'Registro Procesado con Éxito'
            ]);
        } else {

            $data = GuideWorkerRegistration::find($request->id);
            $data->ha_informado_conapdis                         =          $request->ha_informado_conapdis;
            $data->ultimo_periodo_inf                            =          ($request->ultimo_periodo_inf) ? $request->ultimo_periodo_inf : '';
            $data->constancia_primer_sem                         =          ($request->constancia_primer_sem) ? $request->constancia_primer_sem : '';
            $data->date_primer_sem                               =          ($request->date_primer_sem) ? $request->date_primer_sem : ''; //date("Y-m-d")
            $data->constancia_segundo_sem                        =          ($request->constancia_segundo_sem) ? $request->constancia_segundo_sem : '';
            $data->date_segundo_sem                              =          ($request->date_segundo_sem) ? $request->date_segundo_sem : '';
            $data->guide_inspection_id                           =          ($request->guide_inspection_id) ? $request->guide_inspection_id : '';
            $data->periodo_id                                    =          ($request->periodo_id) ? $request->periodo_id : '';
            $data->save();
            //$data->update($request->all());
            return response()->json([
                'data'    => $data,
                'success' => true,
                'message' => 'Registro Actualizado con Éxito'
            ]);
        }
    }

    public function storePerEdificaciones(Request $request)
    {
        $artFields = [];
        $artSum = 0;
        foreach ($request->all() as $key => $value) {
            if (strpos($key, 'art_') === 0 && is_numeric($value)) {
                // Renombrar clave: art_54 => Art 54, art_48 => Art 48, etc.
                $label = preg_replace('/^art_(\d+)/', 'Art $1', $key);
                $artFields[$label] = floatval($value);
                $artSum += floatval($value);
            }
        }
        // Ahora tienes $artFields con claves renombradas y $artSum como suma total
        // dd(['artFields' => $artFields, 'artSum' => $artSum]); // Para depuración

        $boletaCreada = false; // Nueva variable para rastrear si se creó una boleta
        if ($request->estacionamientos === 'no') {
            $this->art54 = true;
            Session::put('art54', true);
            \Log::info('Session set: art54', ['art54' => Session::get('art54')]);
        }

        // Agrupaciones de campos por categorías
        $campos_rampas = [
            'aceras_salientes',
            'rampas_en_aceras',
            'ancho_en_aceras',
            'pendiente_en_aceras',
            'modificacion_pavimento_aceras',
            'franjas_de_paso_aceras',
            'tapas_en_aceras',
            'plataforma_de_descanso_en_aceras',
            'modificaciones_en_aceras',
            'rampas_plazas_parques',
            'juntas_rampas'
        ];

        $campos_pictogramas = [
            'pictogramas',
            'edificaciones_senales',
            'simbolo_internacional_senalizacion',
        ];

        $campos_estacionamientos = [
            'estacionamientos',
        ];

        $campos_remodelacion_banos = [
            'de_los_servicios_sanitarios',
            'senalizacion',
            'lavamanos',
            'accesorios_sanitarios',
            'excusado_bano_publico',
            'urinarios',
            'duchas',
        ];

        $campos_servicios_generales = [
            "acceso_planta_baja",
            "acceso_pb_vertical",
            "de_los_pasillos",
            "de_las_escaleras",
            "de_las_barandas",
            "de_las_puertas",
            "de_los_puntos_de_control",
            "de_los_ascensores",
            "altura_cerradura_ventanas",
            "tomas_electricidad",
            "lugar_de_esparcimiento",
            'lugares_silla_rueda_vision',
            'bancos_en_plaza',
        ];
        $campos_personas_discapacidad = [
            "lugares_silla_rueda_vision",
            "participacion_discapacidad_deporte",
            "participacion_discapacidad_cultural",
            "turismo_accesible",
            "puestos_adaptados_discapacidad",
            "entradas_directas_discapacidad",
            "espacio_traslado_ayudas_discapacidad",
            "simbolo_placa_autoridad",
            "mensajes_promueven_respeto",
            "animales_asistencia",
            "acceso_servicios_inclusion_auditiva",
            "programacion_tv_campanas_discapacidad",
            "garantia_derecho_educacion",
            "niveles_de_modalidad_formacion",
            "tres_por_ciento",
            "cumple_programas_servicios"
        ];

        // Nuevo arreglo para el resumen de días por categoría
        $resumen_dias = [];

        // Función auxiliar para procesar cada grupo
        $procesarGrupo = function($campos, $dias, $categoria) use ($request, &$resumen_dias) {
            $agregado = false;
            foreach ($campos as $campo) {
                if (!$request->has($campo) || $request->input($campo) != 'si') {
                    if (!$agregado) {
                        $resumen_dias[] = [
                            'categoria' => $categoria,
                            'dias' => $dias
                        ];
                        $agregado = true;
                    }
                }
            }
        };

        // Procesar cada grupo de campos (solo una vez por categoría)
        $procesarGrupo($campos_rampas, 5, 'RAMPAS');
        $procesarGrupo($campos_pictogramas, 15, 'PICTOGRAMAS');
        $procesarGrupo($campos_estacionamientos, 15, 'ESTACIONAMIENTOS');
        $procesarGrupo($campos_remodelacion_banos, 15, 'REMODELACION_BANOS');
        $procesarGrupo($campos_servicios_generales, 45, 'SERVICIOS_GENERALES');
        $procesarGrupo($campos_personas_discapacidad, 90, 'PERSONAS_DISCAPACIDAD');

        // Obtener el rango mayor de días del resumen
        $dias_maximos = 0;
        if (!empty($resumen_dias)) {
            $dias_maximos = max(array_column($resumen_dias, 'dias'));
            // Aquí puedes aplicar $dias_maximos a la empresa según tu lógica
            // Por ejemplo: $empresa->dias_para_cumplimiento = $dias_maximos;
        }

        // ...existing code...
        // Verificar los demás campos (excepto "estacionamientos")
        $campos_articulo_49 = [
            "aceras_salientes",
            "rampas_en_aceras",
            "edificaciones_senales",
            "simbolo_internacional_senalizacion",
            "estacionamientos",
            "acceso_planta_baja",
            "acceso_pb_vertical",
            "de_los_pasillos",
            "de_las_escaleras",
            "de_las_barandas",
            "de_las_puertas",
            "de_los_puntos_de_control",
            "de_los_ascensores",
            "de_los_servicios_sanitarios",
            "senalizacion",
            "lavamanos",
            "barra_de_sosten",
            "accesorios_sanitarios",
            "excusado_bano_publico",
            "urinarios",
            "duchas",
            "altura_cerradura_ventanas",
            "tomas_electricidad",
            "lugar_de_esparcimiento",
            "lugares_psr",
            "lugares_silla_rueda_vision",
            "participacion_discapacidad_deporte",
            "participacion_discapacidad_cultural",
            "turismo_accesible",
            "puestos_adaptados_discapacidad",
            "entradas_directas_discapacidad",
            "espacio_traslado_ayudas_discapacidad",
            "simbolo_placa_autoridad",
            "mensajes_promueven_respeto",
            "acceso_animales_asistencia",
            "acceso_servicios_inclusion_auditiva",
            "programacion_tv_campanas_discapacidad",
            "garantia_derecho_educacion",
            "niveles_de_modalidad_formacion",
            "tres_por_ciento",
            "cumple_programas_servicios"
        ];

        foreach ($campos_articulo_49 as $campo) {
            // Check if the field exists and is not 'si'
            if (!$request->has($campo) || $request->input($campo) != 'si') {
                $this->art49 = true;
                Session::put('art49', true);
                \Log::info('Session set: art49', ['art49' => Session::get('art49')]);
                break;
            }
        }
        
        if(Session::get('new_inspection')) {
            $boletaCreada = $this->validateBallotTwo($request,$artFields,$artSum);
        }
       

        if ($request->id == null) {

            // Obtener todos los campos fillable del modelo
            $fillable = (new \App\Models\GuideAccessibilityReq())->getFillable();
            $insertData = [];
            foreach ($fillable as $field) {
                $insertData[$field] = $request->has($field) ? $request->input($field) : null;
            }
            $data = GuideAccessibilityReq::create($insertData);

            $message = 'Registro Procesado con Éxito';
            if ($boletaCreada) {
                $message .= ' - Se ha aplicado la boleta Sancionatoria # 2 por Incumplimiento';
            }

            return response()->json([
                'data'    => $data,
                'success' => true,
                'message' => $message,
                'boleta_creada_2' => $boletaCreada,
                'dias_maximos' => $dias_maximos,
                'resumen_dias' => $resumen_dias,
                'art_fields' => $artFields,
            ]);
        } else {
            $data = GuideAccessibilityReq::find($request->id);
            $data->update($request->all());

            $message = 'Registro Actualizado con Éxito';
            if ($boletaCreada) {
                $message .= ' - Se ha aplicado la boleta Sancionatoria # 2 por Incumplimiento';
            }

            return response()->json([
                'data'    => $data,
                'success' => true,
                'message' => $message,
                'boleta_creada_2' => $boletaCreada,
                'dias_maximos' => $dias_maximos,
                'resumen_dias' => $resumen_dias
            ]);
        }
 
    }

    private function validateBallotTwo($request,$artFields,$artSum)
    {
        $boletaCreada = false;

        if ((Session::get('art48') || Session::get('art49') || Session::get('art54')) && Session::get('new_inspection')) {
            //aqui se guaradará el registro de la boleta aplicada
            $boleta = new SanctioningTicket();
            $boleta->user_id = $request->user_id;
            $boleta->busine_id = $request->busine_id;
            $boleta->guide_inspection_id = $request->guide_inspection_id;
            $boleta->current_date = date('Y-m-d');
            $boleta->ticket_type = 'boleta 2';
            $boleta->art_48 = (Session::get('art48')) ? 'si' : '';
            $boleta->art_49 = (Session::get('art49')) ? 'si' : '';
            $boleta->art_54 = (Session::get('art54')) ? 'si' : '';
            $boleta->total_fine_amount = $artSum; // Aquí puedes definir el monto total si es necesario
            $boleta->save();
            $boletaCreada = true;

            // Insertar en PendingPayment
            \App\Models\PendingPayment::create([
                'busine_id'    => $request->busine_id,
                'payable_type' => 'App\\Models\\SanctioningTicket',
                'payable_id'   => $boleta->id,
                'module_id'    => 4,
                'description'  => 'Registro único de empresa',
                'amount'       => '1000',
                'status'       => 'pending',
            ]);
        }

            foreach ($artFields as $nombre => $monto) {
                SanctioningTicketArticle::create([
                    'sanctioning_ticket_id' => $boleta->id,
                    'nombre_articulo' => $nombre,
                    'monto' => $monto,
                ]);
                
            }

            return $boletaCreada;
        
    }

    public function saveObservacion(Request $request)
    {
        if ($request->observation_id == null) {



            $guideObserv = GuideObservation::create([
                'user_id'                        => 1,
                'guide_inspection_id'            => $request->guide_inspection_id,
                'date_observation'                => $request->date_observation,
                'observation'                    => $request->observation
            ]);



            return response()->json([
                'data'    => $guideObserv,
                'success' => true,
                'message' => 'Registro Procesado con Éxito'
            ]);
        } else {

            $data = GuideObservation::find($request->observation_id);
            $data->update($request->all());
            return response()->json([
                'data'    => $data,
                'success' => true,
                'message' => 'Registro Actualizado con Éxito'
            ]);
        }
    }

    public function eliminarObservacion(Request $request)
    {
        $data = GuideObservation::find($request->id);
        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Registro Eliminado con Éxito'
        ]);
    }

    public function getObservaciones($id)
    {
        $guideObserv = GuideObservation::where('guide_inspection_id', $id)->get();

        return response()->json(['list' => $guideObserv]);
    }

    public function finish(Request $request)
    {
    \Log::info('Valor de las variables de sesión:', [
        'art48' => Session::get('art48'),
        'art49' => Session::get('art49'),
        'art54' => Session::get('art54'),
        'incumplimiento' => Session::get('incumplimiento'),
        'decla' => Session::get('decla'),
    ]);
        //esta son las variables que validaran si se crea la boleta de ordenamiento o el acta de cumplimiento y el certificado ABI
        
        if(Session::get('art48') || Session::get('art49') || Session::get('art54') || Session::get('incumplimiento') || Session::get('decla')) {
            $busine   = Busine::find($request->busine_id);
            //$guide    = GuideInspection::where('busine_id', $busine->id)->first();
            $expedient = ($busine) ? $busine->expedient : null;
            //crea la boleta de ordenamiento
            $act = OrderingBallot::create([
                'num_boleta'    => $this->numBoleta(),
                'date'          => date('Y-m-d'),
                'hour'          => date('H:i:s'),
                'expedient_id'  => $expedient->id,
                'guide_id'      => $request->guide_inspection_id,
                'busine_id'     => $busine->id,
                'user_id_inspector' => Auth::user()->id
            ]);

            // NUEVO: Consultar GuideAccessibilityReq y voltear valores para OrderingDetails
            $guideReq = GuideAccessibilityReq::where('guide_inspection_id', $request->guide_inspection_id)->first();
            if ($guideReq) {
                $fields = $guideReq->getFillable();
                $orderingDetailsData = [];
                foreach ($fields as $field) {
                    if (in_array($field, ['created_at', 'updated_at', 'deleted_at', 'guide_inspection_id'])) continue;
                    $valor = $guideReq->$field;
                    // Voltear valores: si es 'si' o 'SI' o 'Si' => 'no', si es 'no' o 'NO' o 'No' => 'si', si es '1' => '0', si es '0' => '1'
                    if (is_string($valor)) {
                        if (strtolower($valor) === 'si') {
                            $orderingDetailsData[$field] = 'no';
                        } elseif (strtolower($valor) === 'no') {
                            $orderingDetailsData[$field] = 'si';
                        } elseif ($valor === '1') {
                            $orderingDetailsData[$field] = '0';
                        } elseif ($valor === '0') {
                            $orderingDetailsData[$field] = '1';
                        } else {
                            $orderingDetailsData[$field] = $valor;
                        }
                    } else {
                        // Si es numérico, 1 <-> 0
                        if ($valor === 1) {
                            $orderingDetailsData[$field] = 0;
                        } elseif ($valor === 0) {
                            $orderingDetailsData[$field] = 1;
                        } else {
                            $orderingDetailsData[$field] = $valor;
                        }
                    }
                }
                // Asociar con la boleta y la inspección
                $orderingDetailsData['guide_inspection_id'] =  $request->guide_inspection_id;
                $orderingDetailsData['created_at'] = now();
                $orderingDetailsData['updated_at'] = now();
                OrderingBallotsDetail::create($orderingDetailsData);
            }
        } else {

            $acta = $this->generarActa($request);
            if ($acta == 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe Expediente Asociado a la Empresa'
                ]);
            } elseif ($acta == 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe Guía de Inspección Asociada a la Empresa'
                ]);
            } elseif ($acta == 3) {
                $certificado = $this->generarCertificado($request->busine_id);
            } elseif ($acta == 4) {
                return response()->json([
                    'success' => false,
                    'message' => 'No existe Empresa Asociada'
                ]);
            }
            //crea el acta de cumplimiento y el certificado ABI
            //$request->guide_inspection_id
         
        }

        //eliminar las variables de sesión
        Session::forget('art48');
        Session::forget('art49');
        Session::forget('art54');
        Session::forget('incumplimiento');
        Session::forget('decla');
        Session::forget('new_inspection');
        //end 
     
        return response()->json([
            'success' => true,
            'message' => 'Registro Procesado con Éxito'
        ]);
    }

    //getData
    public function getDatosAdmin(Request $request)
    {

        switch ($request->steep) {
            case 1:
                $data     =   DB::table('guidelabor_insertions as gi')
                    ->join('guide_inspections as gui', 'gi.guide_inspection_id', '=', 'gui.id')
                    ->where('gui.id', $request->id)
                    ->first();
                //dd($data);
                break;
            case 2:
                //dd($request->all());
                $data       =   GuidePreferentialAttention::where('guide_inspection_id', $request->id)->first();
                break;
            case 3:
                $data       =   GuideWorkerRegistration::where('guide_inspection_id', $request->id)->first();
                break;
            case 4:
                $data       =   GuideAccessibilityReq::where('guide_inspection_id', $request->id)->first();
                break;
            case 5:
                $data       =   GuideWorkerRegistration::where('guide_inspection_id', $request->id)->first();
                break;
            case 6:
                $data       =   GuideWorkerRegistration::where('guide_inspection_id', $request->id)->first();
                break;
        }




        return response()->json(['list' => $data]);
    }

    public function generarActa(Request $request)
    {

        $busine             =       Busine::find($request->busine_id);

        if (isset($busine)) {
            $guide              =       GuideInspection::where('busine_id', $busine->id)->first();

            $expedient          =       $busine->expedient;

            if (!isset($expedient)) {
                return 1;
            }

            if (!isset($guide)) {
                return 2;
            }

            $act                =       ActOfCompliance::create([
                'num_acta'      =>      $this->numActa(),
                'date'          =>      date('Y-m-d'),
                'hour'          =>      date('H:i:s'),
                'expedient_id'  =>      $expedient->id,
                'guide_id'      =>      $guide->id,
                'busine_id'     =>      $busine->id,
                'user_id_inspector' =>  Auth::user()->id
            ]);

            return 3;
        } else {
            return 4;
        }
    }

    public function generarBoleta(Request $request)
    {

        $busine             =       Busine::find($request->busine_id);

        $guide              =       GuideInspection::where('busine_id', $busine->id)->first();

        $expedient          =       ($busine) ? $busine->expedient : null;   //Expedient::where('busine_id', $busine->id)->first();

        if (!isset($expedient)) {
            return 1;
        }

        if (!isset($guide)) {
            return 2;
        }

        $act                =       OrderingBallot::create([
            'num_boleta'    =>      $this->numBoleta(),
            'date'          =>      date('Y-m-d'),
            'hour'          =>      date('H:i:s'),
            'expedient_id'  =>      $expedient->id,
            'guide_id'      =>      $guide->id,
            'busine_id'     =>      $busine->id,
            'user_id_inspector' =>  Auth::user()->id
        ]);



        return 3;
    }

    public function getBoleta(Request $request)
    {

        $acta = OrderingBallot::with(['expedient', 'guide', 'busine'])
            ->where('id', $request->id)
            ->first();

        return response()->json($acta);
    }

    public function getActa(Request $request)
    {
        $acta = ActOfCompliance::with(['expedient', 'guide', 'busine'])
            ->where('id', $request->id)
            ->first();

        return response()->json($acta);
    }

    public function boletaPdf($id)
    {
        $boleta = OrderingBallot::where('busine_id', $id)->first();

        //$data["email"]  = 'villegasg712@gmail.com';
        //$data["title"]  = "Empresa Registrada";
        //$data["body"]   = "Gracias por registrarte a CONAPDIS";
        $data["boleta"] = $boleta;


        $pdf = \PDF::loadView('admin.pdf.boletaOrdenamiento', $data);


        /*Mail::send('busine_mail', $data, function ($message) use ($data, $pdf) {
            $message->to($data["email"], $data["email"])
                ->subject($data["title"])
                ->attachData($pdf->output(), "EmpresaRegistrada.pdf");
        });*/




        return view('admin.pdf.boletaOrdenamiento', compact('boleta'));
    }

    public function numBoleta()
    {
        $num_boleta = OrderingBallot::whereNotNull('num_boleta')->get()->last();

        if (isset($num_boleta)) {
            return '0000' . $num_boleta->num_boleta + 1;
        } else {
            return '00001';
        }
    }

    public function numGuia()
    {
        $num_guia = GuideInspection::whereNotNull('num_guia')->get()->last();

        if (isset($num_guia)) {
            return '0000' . $num_guia->num_guia + 1;
        } else {
            return '00001';
        }
    }

    public function numActa()
    {
        $num_acta = ActOfCompliance::whereNotNull('num_acta')->get()->last();

        if (isset($num_acta)) {
            return '0000' . $num_acta->id + 1;
        } else {
            return '00001';
        }
    }

    public function pdfShow($id)
    {
        $guide = GuideInspection::with(['user_id_inspector', 'user_id_inspector.position', 'inspection_unit'])->where('id', $id)->first();
        $guide['guideAccessibilityReq']       = DB::table('guide_accessibility_reqs as gar')->where('gar.guide_inspection_id', $id)->first();
        $guide['guidelaborInsertion']         = GuidelaborInsertion::where('guide_inspection_id', $id)->first();
        $guide['guideObservation']            = GuideObservation::where('guide_inspection_id', $id)->first();
        $guide['guidePreferentialAttention']  = GuidePreferentialAttention::where('guide_inspection_id', $id)->first();
        $guide['guideWorkerRegistration']     = GuideWorkerRegistration::where('guide_inspection_id', $id)->first();
        $guide['bussines']                    = Busine::with(['guideInspection', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($guide->busine_id);

        return PDF::loadView('admin.pdf.guide_inspection', compact('guide'))->stream('archivo.pdf');
    }

    public function tabDinamico(Request $request, $tabId)
    {
        $busineId = $request->input('busine_id');
        $id = $busineId ?: $tabId;

        $busine     = Busine::with(['company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($busineId);
        $user       = User::where('empresa_id', $busineId)->first();
        $periods    = Period::all();
        $inspectionReq = InspectionRequest::where('bussine_id', $busineId)->first();
        $expedient  = ($busine) ? $busine->expedient : null;
        $inspectionUnit = InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
        $positions  = Position::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');
        $occupation_types = OccupationType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
        $guiaInspection = GuideInspection::where('busine_id', $busineId)->where('id',$tabId)->first();
        $guideLaborInsertion = GuidelaborInsertion::where('guide_inspection_id', $tabId)->first();
        $guidePreferencialAtention = GuidePreferentialAttention::where('guide_inspection_id', $tabId)->first();
        $guiderWorkerRegistration = GuideWorkerRegistration::where('guide_inspection_id', $tabId)->first();
        $guideEdificaciones = GuideAccessibilityReq::where('guide_inspection_id', $tabId)->first();

        $id_guide = '';
        if (isset($guiaInspection)) {
            $num_guia = $guiaInspection->num_guia;
            $id_guide = $guiaInspection->id;
        } else {
            $num_guia = $this->numGuia();
        }
        $inspection_unit = (auth()->user()->inspection_unit) ? auth()->user()->inspection_unit->id : null;
        $dynamicTabs = [
            [
                'id' => 2,
                'title' => 'Reinspección',
                'icon' => 'flaticon2-user-1 text-info',
            ],
            [
                'id' => 3,
                'title' => 'Reinspección',
                'icon' => 'flaticon2-group text-warning',
            ],
            [
                'id' => 4,
                'title' => 'Reinspección',
                'icon' => 'flaticon2-architecture-and-city text-success',
            ],
        ];


        $data = [
            'positions' => $positions,
            'periods' => $periods,
            'occupation_types' => $occupation_types,
            'inspectionReq' => $inspectionReq,
            'num_guia' => $num_guia,
            'expedient' => $expedient,
            'busine' => $busine,
            'inspectionUnit' => $inspectionUnit,
            'id_guide' => $id_guide,
            'inspection_unit' => $inspection_unit,
            'guiaInspection' => $guiaInspection,
            'guideLaborInsertion' => $guideLaborInsertion,
            'guidePreferencialAtention' => $guidePreferencialAtention,
            'guiderWorkerRegistration' => $guiderWorkerRegistration,
            'guideEdificaciones' => $guideEdificaciones,
            'dynamicTabs' => $dynamicTabs
        ];

        return response()->json($data);
    }

    public function getNextNumGuia(Request $request)
    {
        
        $busine = Busine::with('estado')->where('id',$request->busine_id)->first();
        
        if ($busine && $busine->estado && isset($busine->estado->nombre)) {
            $estado_letras = strtoupper(substr($busine->estado->nombre, 0, 3));
        }
        if($estado_letras == 'DIS'){
           $estado_letras = 'DTTO'; 
        }
       $guide = GuideInspection::where('id', $request->parent_id)->first();
       if($guide){
            $expediente = $guide->expedient_id;
       }
       $num_reinspeccion = GuideInspection::where('parent_id',$request->parent_id)->get();
        $new_inspection = true; 
        Session::put('new_inspection', $new_inspection); // Variable para indicar si es una nueva inspección
        $num_guia = $this->nextnumGuia();
        return response()->json([
            'num_guia' => $num_guia,
            'estado_letras' => $estado_letras,
            'expediente' => isset($expediente) ? $expediente : null,
            'num_reinspeccion' => $num_reinspeccion
        ]);
    }
}
