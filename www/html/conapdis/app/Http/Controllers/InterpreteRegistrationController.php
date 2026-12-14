<?php

namespace App\Http\Controllers;


use App\Models\State;
use App\Models\Gender;
use App\Models\Parish;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\FileUpload;
use App\Models\Municipality;
use App\Models\Relationship;
use Illuminate\Http\Request;
use App\Models\GsInterpreter;
use App\Models\RequestResponse;
use App\Models\TrainingRequest;
use App\Models\TypeInterpreter;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\LevelInstruction;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Mail\EnviarArchivoAdjunto;
use Illuminate\Support\Facades\DB;
use App\Models\DocumentRequirement;
use App\Models\GsInterpreterCourse;
use App\Models\RequirementTraining;
use App\Models\TrainingAttendances;
use App\Http\Controllers\Controller;
use App\Models\FormationRequirement;
use Illuminate\Support\Facades\Mail;
use App\Models\Gestion\GfamPcdAdvices;
use App\Models\GsInterpreterReference;
use App\Models\GsInterpreterEmployment;
use Illuminate\Support\Facades\Storage;
use App\Models\GsCommunityParticipation;
use App\Models\GsInterpreterEducational;
use App\Models\GsInterpreterPerformance;

class InterpreteRegistrationController extends Controller
{

    protected $_table   = "gs_interpreters";
    protected $_module  = "interpreters";
    protected $_model   = GsInterpreter::class;
    //protected $_model_2 = RequestResponse::class;
    protected $_title  = "Listado de Interpretes";

    public function __construct()
    {
        parent::__construct();
    }


    public function index(Request $request)
    {
        $states    = State::all();
        $genders    = Gender::all();

        $gradosdiscapacidad = GradoDiscapacidad::all();
        $tipodiscapacidad   = TipoDiscapacidad::all();
        $tipointerpretes    = TypeInterpreter::all();
        $levelIntruccion    = LevelInstruction::all();
        $relationship       = Relationship::all();

        return view('interpreters.index', compact('gradosdiscapacidad', 'tipodiscapacidad', 'genders', 'states', 'tipointerpretes', 'levelIntruccion', 'relationship'));
    }


    public function storeStep1(Request $request)
    {
        try {
            DB::beginTransaction();

            $request['have_discapacidad'] = ($request->have_discapacidad == 'on') ? 1 : 0;
            $request['have_ayuda_tecnica'] = ($request->have_ayuda_tecnica == 'on') ? 1 : 0;
            $request['have_family_discapacity'] = ($request->have_family_discapacity == 'on') ? 1 : 0;
            $imageFilename = null;

            if ($request->hasFile('image')) {
                $originalFilename = $request->file('image')->getClientOriginalName();
                $imageFilename = $originalFilename;
                FileUpload::storeImage($request, 'app/public/interpretes', 'image');
            }


            $obj = $this->_model::updateOrCreate(
                ['id' => $request->id],
                $request->except('gfam_pcd_advice_id', 'id', 'user_id', 'image') + ['image' => $imageFilename]
            );

            if ($obj) {
                $data = $request->all();

                Mail::send('busine_mail', compact('data'), function ($message) use ($data, $request) {
                    $message->to($request->email, $request->email)
                        ->subject('Registro de Interprete');
                });
                /* Con este codigo se adjunta un archivo existente que no sea dinamico en un correo para descargarlo */

                //$rutaDelArchivo = storage_path('app\public\sub17.pdf'); // Reemplaza con la ruta real de tu archivo
                //$nombreDelArchivoParaMostrar = 'CertificadoDigital.pdf'; // Opcional: nombre para mostrar

                // Mail::to('juandiego1410@gmail.com')->send(new EnviarArchivoAdjunto($rutaDelArchivo, $nombreDelArchivoParaMostrar));

                /* con este codigo se crea de forma dinamica un archivo para luego adjuntarlo al correo 
                $empresa = 'Arrau Technology HDD';
                $fecha_pago = now()->format('d-m-Y');

                $pdf = Pdf::loadView('pdfs.recibo_pago', ['empresa' => $empresa, 'fecha_pago' => $fecha_pago])->output();

                Mail::send('file_attach', [], function ($message) use ($pdf, $empresa) {
                    $message->to('juandiego1410@gmail.com')->subject('Notificación de Pago');
                    $message->attachData($pdf, 'CertificadoDigital.pdf', ['mime' => 'application/pdf']);
                });*/

                // con este codigo se envia la notificacion ala empresa

                /* $data["document_requeriments"]  =  DocumentRequirement::where('is_active', 1)->get();

                Mail::send('admin.mail.notificaciones_empresas', compact('data'), function ($message) use ($data, $request) {
                    $message->to($request->email, $request->email)
                        ->subject('Registro de Interprete');
                }); */



                DB::commit();
            } else {
                DB::rollBack();
                return response()->json(["success" => false, "message" => "Error al guardar el registro."]);
            }

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
    }

    public function storeStep5(Request $request)
    {
        try {
            // Obtener gs_interpreter_id del request o validar que exista
            $interpreterId = $request->input('gs_interpreter_id') 
                ?? $request->input('interpreter_id')
                ?? null;
            
            // Validar que gs_interpreter_id exista y sea válido
            if (empty($interpreterId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El ID del intérprete (gs_interpreter_id) es requerido. Asegúrese de guardar el Paso 1 primero.'
                ], 422);
            }
            
            $interpreterId = (int) $interpreterId;
            
            // Verificar que el intérprete exista
            if ($interpreterId <= 0 || !GsInterpreter::where('id', $interpreterId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de intérprete inválido o ausente. Debe referenciar un intérprete existente.'
                ], 422);
            }
            
            // Asegúrate de que el campo JSON esté correctamente formateado
            $data = $request->all();
            
            // Asegurar que gs_interpreter_id esté presente en los datos
            $data['gs_interpreter_id'] = $interpreterId;
            
            // Si el campo JSON está en un formato específico, asegúrate de que esté correctamente formateado
            // Por ejemplo, si el campo JSON es 'trades_performed', asegúrate de que sea un arreglo
            if (isset($data['trades_performed']) && is_array($data['trades_performed'])) {
                $data['trades_performed'] = json_encode($data['trades_performed']);
            }
            
            // Normalizar booleanos provenientes de checkboxes
            if (isset($data['have_been_certified'])) {
                $data['have_been_certified'] = $data['have_been_certified'] === 'on' ? 1 : (int) $data['have_been_certified'];
            }

            $obj = GsInterpreterPerformance::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar específicamente errores de clave foránea
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'foreign key constraint') !== false) {
                $logId = Helpers::logError($e, $request);
                return response()->json([
                    'success' => false,
                    'message' => 'Error de integridad: El ID del intérprete no existe. Asegúrese de guardar el Paso 1 primero.',
                    'log_id' => $logId
                ], 422);
            }
            throw $e; // Re-lanzar si no es un error de clave foránea
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el desempeño profesional. ' . $e->getMessage(),
                'log_id' => $logId
            ], 500);
        }
    }

    public function storeStep6(Request $request)
    {
        try {
            // Obtener gs_interpreter_id del request o validar que exista
            $interpreterId = $request->input('gs_interpreter_id') 
                ?? $request->input('interpreter_id')
                ?? null;
            
            // Validar que gs_interpreter_id exista y sea válido
            if (empty($interpreterId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El ID del intérprete (gs_interpreter_id) es requerido. Asegúrese de guardar el Paso 1 primero.'
                ], 422);
            }
            
            $interpreterId = (int) $interpreterId;
            
            // Verificar que el intérprete exista
            if ($interpreterId <= 0 || !GsInterpreter::where('id', $interpreterId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de intérprete inválido o ausente. Debe referenciar un intérprete existente.'
                ], 422);
            }
            
            $data = $request->all();
            
            // Asegurar que gs_interpreter_id esté presente en los datos
            $data['gs_interpreter_id'] = $interpreterId;

            $obj = GsInterpreterEmployment::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar específicamente errores de clave foránea
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'foreign key constraint') !== false) {
                $logId = Helpers::logError($e, $request);
                return response()->json([
                    'success' => false,
                    'message' => 'Error de integridad: El ID del intérprete no existe. Asegúrese de guardar el Paso 1 primero.',
                    'log_id' => $logId
                ], 422);
            }
            throw $e; // Re-lanzar si no es un error de clave foránea
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el empleo. ' . $e->getMessage(),
                'log_id' => $logId
            ], 500);
        }
    }

    public function storeStep7(Request $request)
    {
        try {
            // Obtener gs_interpreter_id del request o validar que exista
            $interpreterId = $request->input('gs_interpreter_id') 
                ?? $request->input('interpreter_id')
                ?? null;
            
            // Validar que gs_interpreter_id exista y sea válido
            if (empty($interpreterId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El ID del intérprete (gs_interpreter_id) es requerido. Asegúrese de guardar el Paso 1 primero.'
                ], 422);
            }
            
            $interpreterId = (int) $interpreterId;
            
            // Verificar que el intérprete exista
            if ($interpreterId <= 0 || !GsInterpreter::where('id', $interpreterId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de intérprete inválido o ausente. Debe referenciar un intérprete existente.'
                ], 422);
            }
            
            $data = $request->all();
            
            // Asegurar que gs_interpreter_id esté presente en los datos
            $data['gs_interpreter_id'] = $interpreterId;

            $obj = GsCommunityParticipation::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar específicamente errores de clave foránea
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'foreign key constraint') !== false) {
                $logId = Helpers::logError($e, $request);
                return response()->json([
                    'success' => false,
                    'message' => 'Error de integridad: El ID del intérprete no existe. Asegúrese de guardar el Paso 1 primero.',
                    'log_id' => $logId
                ], 422);
            }
            throw $e; // Re-lanzar si no es un error de clave foránea
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la participación comunitaria. ' . $e->getMessage(),
                'log_id' => $logId
            ], 500);
        }
        //return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }


    public function destroy($id)
    {
        try {
            $obj = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    public function getMunicipios($id)
    {
        $municipalitybystate = Municipality::where('estado_id', $id)->get();
        return response()->json($municipalitybystate);
    }

    public function getParishes($id)
    {
        $parishes = Parish::where('municipio_id', $id)->get();
        return response()->json($parishes);
    }

    public function getDataReference(Request $request, $id)
    {
        $paginate = Paginate::get(
            GsInterpreterReference::class,
            $request,
            'gs_interpreter_references',
            null,
            function ($query) use ($id) {
                return $query->where('gs_interpreter_id', $id);
            }
        );

        return response()->json($paginate);
    }

    public function getDataEducation(Request $request, $id)
    {
        $paginate = Paginate::get(
            GsInterpreterEducational::class,
            $request,
            'gs_interpreter_educationals',
            'levelInstruction',
            function ($query) use ($id) {
                return $query->where('gs_interpreter_id', $id);
            }
        );

        return response()->json($paginate);
    }

    public function getDataCursos(Request $request, $id)
    {
        $paginate = Paginate::get(
            GsInterpreterCourse::class,
            $request,
            'gs_interpreter_courses',
            null,
            function ($query) use ($id) {
                return $query->where('gs_interpreter_id', $id);
            }
        );

        return response()->json($paginate);
    }

    public function storeReference(Request $request)
    {
        try {
            // Obtener gs_interpreter_id del request o validar que exista
            $interpreterId = $request->input('gs_interpreter_id') 
                ?? $request->input('interpreter_id')
                ?? null;
            
            // Validar que gs_interpreter_id exista y sea válido
            if (empty($interpreterId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El ID del intérprete (gs_interpreter_id) es requerido. Asegúrese de guardar el Paso 1 primero.'
                ], 422);
            }
            
            $interpreterId = (int) $interpreterId;
            
            // Verificar que el intérprete exista
            if ($interpreterId <= 0 || !GsInterpreter::where('id', $interpreterId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de intérprete inválido o ausente. Debe referenciar un intérprete existente.'
                ], 422);
            }
            
            // Validar campos requeridos
            $validated = $request->validate([
                'identity_card'     => 'required|string|max:30',
                'full_name'         => 'required|string|max:255',
                'contact'           => 'nullable|string|max:255',
            ]);

            // Preparar datos asegurando que gs_interpreter_id esté presente
            $data = [
                'gs_interpreter_id' => $interpreterId,
                'identity_card'     => $validated['identity_card'],
                'full_name'         => $validated['full_name'],
                'contact'           => $validated['contact'] ?? null,
            ];

            // Si viene id, actualizamos; si no, creamos
            if ($request->filled('id')) {
                $obj = GsInterpreterReference::updateOrCreate(
                    ['id' => $request->id],
                    $data
                );
            } else {
                $obj = GsInterpreterReference::create($data);
            }

            return response()->json([
                'data' => $obj, 
                'success' => true,
                'message' => 'Referencia guardada exitosamente'
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación en los datos de la referencia',
                'errors'  => $ve->errors(),
            ], 422);
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la referencia. ' . $e->getMessage(),
                'log_id' => $logId
            ], 500);
        }
        //return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    public function storeEducation(Request $request)
    {
        try {
            // Obtener gs_interpreter_id del request o validar que exista
            $interpreterId = $request->input('gs_interpreter_id') 
                ?? $request->input('interpreter_id')
                ?? null;
            
            // Validar que gs_interpreter_id exista y sea válido
            if (empty($interpreterId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El ID del intérprete (gs_interpreter_id) es requerido. Asegúrese de guardar el Paso 1 primero.'
                ], 422);
            }
            
            $interpreterId = (int) $interpreterId;
            
            // Verificar que el intérprete exista
            if ($interpreterId <= 0 || !GsInterpreter::where('id', $interpreterId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de intérprete inválido o ausente. Debe referenciar un intérprete existente.'
                ], 422);
            }
            
            $data = $request->all();
            
            // Asegurar que gs_interpreter_id esté presente en los datos
            $data['gs_interpreter_id'] = $interpreterId;

            $obj = GsInterpreterEducational::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar específicamente errores de clave foránea
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'foreign key constraint') !== false) {
                $logId = Helpers::logError($e, $request);
                return response()->json([
                    'success' => false,
                    'message' => 'Error de integridad: El ID del intérprete no existe. Asegúrese de guardar el Paso 1 primero.',
                    'log_id' => $logId
                ], 422);
            }
            throw $e; // Re-lanzar si no es un error de clave foránea
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la educación. ' . $e->getMessage(),
                'log_id' => $logId
            ], 500);
        }
        //return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    public function storeCursos(Request $request)
    {
        try {
            // Obtener gs_interpreter_id del request o validar que exista
            $interpreterId = $request->input('gs_interpreter_id') 
                ?? $request->input('interpreter_id')
                ?? null;
            
            // Validar que gs_interpreter_id exista y sea válido
            if (empty($interpreterId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El ID del intérprete (gs_interpreter_id) es requerido. Asegúrese de guardar el Paso 1 primero.'
                ], 422);
            }
            
            $interpreterId = (int) $interpreterId;
            
            // Verificar que el intérprete exista
            if ($interpreterId <= 0 || !GsInterpreter::where('id', $interpreterId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de intérprete inválido o ausente. Debe referenciar un intérprete existente.'
                ], 422);
            }
            
            $data = $request->all();
            
            // Asegurar que gs_interpreter_id esté presente en los datos
            $data['gs_interpreter_id'] = $interpreterId;

            $obj = GsInterpreterCourse::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar específicamente errores de clave foránea
            if ($e->getCode() == 23000 && strpos($e->getMessage(), 'foreign key constraint') !== false) {
                $logId = Helpers::logError($e, $request);
                return response()->json([
                    'success' => false,
                    'message' => 'Error de integridad: El ID del intérprete no existe. Asegúrese de guardar el Paso 1 primero.',
                    'log_id' => $logId
                ], 422);
            }
            throw $e; // Re-lanzar si no es un error de clave foránea
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el curso. ' . $e->getMessage(),
                'log_id' => $logId
            ], 500);
        }
        //return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    public function destroyReference($id)
    {
        try {
            $obj = GsInterpreterReference::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return response()->json(["data" => $obj, "success" => true]);
        }
        return response()->json(["data" => [], "error" => __($this->_ERROR_MSG)]);
    }
    public function destroyEducation($id)
    {
        try {
            $obj = GsInterpreterEducational::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return response()->json(["data" => $obj, "success" => true]);
        }
        return response()->json(["data" => [], "error" => __($this->_ERROR_MSG)]);
    }
    public function destroyCursos($id)
    {
        try {
            $obj = GsInterpreterCourse::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return response()->json(["data" => $obj, "success" => true]);
        }
        return response()->json(["data" => [], "error" => __($this->_ERROR_MSG)]);
    }
}
