<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Log;
use Gate;
use App\Models\Sexo;
use App\Models\Etnia;
use App\Models\Country;
use App\Models\Medicos;
use App\Models\Jornadas;
use App\Models\TipoCedula;
use App\Models\Certificado;
use App\Models\Certificados;
use Illuminate\Http\Request;
use App\Models\MotivoReimpresion;
use Illuminate\Support\Facades\DB;
use App\Models\PersonasCertificada;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Models\PersonasDiscapacidade;
use App\Services\CertificadoPdfService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\User;
use App\Http\Requests\StoreCountryRequest;
use App\Http\Requests\UpdateCountryRequest;
use App\Http\Resources\Admin\CountryResource;
use Symfony\Component\HttpFoundation\Response;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Endroid\QrCode\QrCode as EndroidQrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use App\Services\PcdUserProvisioner;


class CertificarApiController extends Controller
{
    protected $pdfService;
    protected $pcdProvisioner;

    private function parseFechaFlexible($fecha): ?string
    {
        if (!$fecha) {
            return null;
        }

        if ($fecha instanceof \DateTimeInterface) {
            return $fecha->format('Y-m-d');
        }

        if (!is_string($fecha)) {
            return null;
        }

        $fecha = trim($fecha);
        if ($fecha === '') {
            return null;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return $fecha;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $fecha)) {
            try {
                $dt = new \DateTime($fecha);
                return $dt->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $fecha)) {
            try {
                $dt = \DateTime::createFromFormat('d/m/Y', $fecha);
                return $dt ? $dt->format('Y-m-d') : null;
            } catch (\Exception $e) {
                return null;
            }
        }

        return null;
    }

    /**
     * Genera un codigo QR (string) intentando minimizar colisiones incluso sin UNIQUE.
     * Usa un advisory lock de MySQL para evitar carreras entre requests concurrentes.
     */
    private function generateUniqueCodigoQr(int $personaId, ?int $excludePersonasCertificadasId = null): string
    {
        $lockName = 'conapdis:codigoqr';
        $lock = DB::selectOne('SELECT GET_LOCK(?, 10) AS l', [$lockName]);
        if (!$lock || (int) ($lock->l ?? 0) !== 1) {
            throw new \RuntimeException('No se pudo adquirir bloqueo para generar QR');
        }

        try {
            $attempts = 0;
            do {
                $attempts++;
                // 32 chars hex-ish, extremadamente baja probabilidad de colisión
                $codigoQr = md5($personaId . '|' . (string) Str::uuid() . '|' . microtime(true) . '|' . random_int(1000, 999999));
                $q = DB::table('personas_certificadas')->where('codigoqr', $codigoQr);
                if ($excludePersonasCertificadasId) {
                    $q->where('id', '!=', $excludePersonasCertificadasId);
                }
                $exists = $q->exists();
            } while ($exists && $attempts < 20);

            if (!empty($exists)) {
                throw new \RuntimeException('No se pudo generar un codigo QR unico');
            }

            return $codigoQr;
        } finally {
            DB::selectOne('SELECT RELEASE_LOCK(?) AS r', [$lockName]);
        }
    }

    /**
     * Resuelve la URL pública de la foto de PCD buscando extensiones comunes si la guardada no existe.
     */
    private function buildPcdPhotoUrl(?string $fileName): ?string
    {
        if (empty($fileName)) {
            return null;
        }

        $base = pathinfo($fileName, PATHINFO_FILENAME);
        $candidates = [
            $fileName,
            $base . '.png',
            $base . '.jpg',
            $base . '.jpeg',
        ];

        foreach ($candidates as $candidate) {
            $path = storage_path('app/public/uploads/pcd/' . $candidate);
            if (file_exists($path)) {
                return url('/storage/uploads/pcd/' . $candidate);
            }
        }

        // Si no existe ninguno, devolver la ruta original para que al menos se vea el intento.
        return url('/storage/uploads/pcd/' . $fileName);
    }

    public function __construct(CertificadoPdfService $pdfService, PcdUserProvisioner $pcdProvisioner)
    {
        $this->pdfService = $pdfService;
        $this->pcdProvisioner = $pcdProvisioner;
    }

    public function index()
    {
        //abort_if(Gate::denies('country_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return CountryResource::collection(Country::all());
    }



    public function store(StoreCountryRequest $request)
    {
        $country = Country::create($request->all());

        return (new CountryResource($country))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Country $country) {}

    public function update(UpdateCountryRequest $request, Country $country)
    {
        $country->update($request->all());

        return (new CountryResource($country))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Country $country)
    {
        abort_if(Gate::denies('country_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $country->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getDiscapacidadesLimitByIdPersona($id)
    {
        $data = DB::select("
            SELECT DISTINCT
                IFNULL(B.nombre,'') as valorGradosDiscapacidades,
                IFNULL(C.nombre,'') as TipoDiscapacidad,
                IFNULL(D.nombre,'') as localizacion,
                IFNULL(X.nombre,'') as especifica,
                IFNULL(s.nombre,'') as general,
                IFNULL(t.nombre,'') as documento 
            FROM personas_discapacidades_tipos_discapacidades A 
            LEFT JOIN grados_discapacidades B ON A.grado_discapacidad_id = B.id 
            LEFT JOIN tipos_discapacidades C ON A.tipos_discapacidad_id = C.id 
            LEFT JOIN localizacion D ON A.localizacion_id = D.id 
            LEFT JOIN personas_discapacidades F ON A.personas_discapacidad_id = F.id
            LEFT JOIN tipos_discapacidad_especifica X on A.tipos_discapacidad_especifica_id = X.id 
            LEFT JOIN tipos_discapacidad_general s on A.tipos_discapacidad_general_id = s.id 
            LEFT JOIN tipos_cedulas t on F.tipos_cedula_id = t.id
            WHERE F.id = ? 
            ORDER BY B.id ASC 
            LIMIT 2
        ", [$id]);

        return response()->json($data);
    }

    private function getDiscapacidades($id)
    {
        $data = DB::select("
            SELECT DISTINCT
                IFNULL(B.nombre,'') as grado,
                IFNULL(C.nombre,'') as TipoDiscapacidad,
                IFNULL(D.nombre,'') as localizacion,
                IFNULL(X.nombre,'') as especifica,
                IFNULL(s.nombre,'') as general,
                IFNULL(t.nombre,'') as documento 
            FROM personas_discapacidades_tipos_discapacidades A 
            LEFT JOIN grados_discapacidades B ON A.grado_discapacidad_id = B.id 
            LEFT JOIN tipos_discapacidades C ON A.tipos_discapacidad_id = C.id 
            LEFT JOIN localizacion D ON A.localizacion_id = D.id 
            LEFT JOIN personas_discapacidades F ON A.personas_discapacidad_id = F.id
            LEFT JOIN tipos_discapacidad_especifica X on A.tipos_discapacidad_especifica_id = X.id 
            LEFT JOIN tipos_discapacidad_general s on A.tipos_discapacidad_general_id = s.id 
            LEFT JOIN tipos_cedulas t on F.tipos_cedula_id = t.id
            WHERE F.id = ? 
            ORDER BY B.id ASC 
            LIMIT 2
        ", [$id]);

        return $data;
    }

    public function getCertificadoByIdPersona($id)
    {
        $tipoSangreCandidates = [];
        if (Schema::hasColumn('personas_discapacidades', 'tiposangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tiposangre, '')";
        }
        if (Schema::hasColumn('personas_discapacidades', 'tipo_sangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tipo_sangre, '')";
        }
        if (Schema::hasColumn('personas_discapacidades', 'tipoSangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tipoSangre, '')";
        }
        if (empty($tipoSangreCandidates)) {
            $tipoSangreColumn = 'NULL';
        } elseif (count($tipoSangreCandidates) === 1) {
            $tipoSangreColumn = $tipoSangreCandidates[0];
        } else {
            $tipoSangreColumn = 'COALESCE(' . implode(', ', $tipoSangreCandidates) . ')';
        }

        $data = DB::select("
            SELECT 
                p.id,
                p.url_foto,
                p.numero_historia_medica,
                b.id as codigoMedico,
                b.nombres as nombreMedico,
                b.numero_registro_medico as RegistroMedico,
                p.numero_folio,
                DATE_FORMAT(p.fecha_emision,'%d/%m/%Y') as fechaEmision,
                DATE_FORMAT(p.fecha_vencimiento,'%d/%m/%Y') as fechaVencimiento,
                p.extravio_id,
                c.numero_certificado,
                a.cedula as Cedula,
                a.nombres as Nombres,
                a.apellidos as Apellidos,
                a.id as personaId,
                o.nombre as Sexo,
                DATE_FORMAT(a.fecha_nacimiento,'%d/%m/%Y') as FechaNacimiento,
                {$tipoSangreColumn} as TipoSangre,
                a.telefono1 as telefono,
                f.nombre as etnia,
                a.pertenece_etnia,
                t.nombre as documento
            FROM personas_certificadas p 
            INNER JOIN personas_discapacidades a ON p.personas_discapacidad_id = a.id
            LEFT JOIN medicos b ON p.medico_id = b.id
            INNER JOIN certificados c ON p.numero_certificado = c.numero_certificado
            LEFT JOIN sexos o ON a.sexo_id = o.id
            LEFT JOIN etnia f ON a.etnia_id = f.id
            LEFT JOIN tipos_cedulas t ON a.tipos_cedula_id = t.id
            WHERE a.id = ?
              AND p.deleted_at IS NULL
              AND a.deleted_at IS NULL
        ", [$id]);

        return response()->json($data);
    }

    public function uploadImage(Request $request)
    {
        // Validamos que se haya enviado un archivo de imagen y que cumpla con ciertos requisitos
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $file = $request->file('file');
        $idpersona = $request->input('idpersona');
        // Guardar siempre como PNG en uploads/pcd/{idpersona}.png
        $fileName = $idpersona . '.png';
        $relativePath = 'uploads/pcd/' . $fileName;
        $fullPath = storage_path('app/public/' . $relativePath);

        // Eliminar imagen previa si existe
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }

        // Asegurarse de que el directorio existe
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        // Convertir a PNG si es necesario
        $image = null;
        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension === 'png') {
            $image = imagecreatefrompng($file->getPathname());
        } elseif ($extension === 'jpg' || $extension === 'jpeg') {
            $image = imagecreatefromjpeg($file->getPathname());
        } elseif ($extension === 'gif') {
            $image = imagecreatefromgif($file->getPathname());
        } else {
            // Si no es un formato soportado, usar move como fallback
            $file->move($dir, $fileName);
        }
        if ($image) {
            imagepng($image, $fullPath);
            imagedestroy($image);
        }

        $response = [
            'ruta' => 'storage/uploads/pcd/' . $fileName,
            'nombrearchivo' => $fileName
        ];
        return response()->json($response, 200);
    }

    /**
     * Subir archivo
     */
    private function uploadFile($baseContentFile, $id)
    {
        // Validar que la cadena base64 sea válida y tenga el formato esperado
        if (empty($baseContentFile) || strpos($baseContentFile, ';base64,') === false) {
            throw new \Exception('La imagen enviada no es válida.');
        }
        $image_parts = explode(';base64,', $baseContentFile);
        if (count($image_parts) !== 2) {
            throw new \Exception('Formato de imagen base64 incorrecto.');
        }
        $image_type_aux = explode('image/', $image_parts[0]);
        if (count($image_type_aux) !== 2) {
            throw new \Exception('Tipo de imagen no detectado.');
        }
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        if ($image_base64 === false) {
            throw new \Exception('No se pudo decodificar la imagen.');
        }
        $fileName = $id . '.png';
        $relativePath = 'uploads/pcd/' . $fileName;
        $fullPath = storage_path('app/public/' . $relativePath);

        // Si existe una imagen previa, eliminarla
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }

        // Asegurarse de que el directorio existe
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        // Guardar la nueva imagen
        file_put_contents($fullPath, $image_base64);

        // Retornar la ruta relativa para guardar en la base de datos
        return $fileName;
    }

    public function getDataLaboral($id=null)
    {
       // try {
            $results = DB::select(
                "SELECT  p.id,
                        b.id as idRazonInactividad, 
                        p.activo,
                        c.id as gradoInstruccion,
                        d.id as areaOMencionId,
                        p.graduado,
                        p.estudia_actualmente as estudiaActualmente,
                        p.institucion,
                        f.id as word,
                        g.id as excel,
                        h.id as powerpoint,
                        p.domina_escritura_braile as dominaEscrituraBraile,
                        p.domina_lenguaje_de_senas as dominaLenguajeDeSenas,
                        p.habla_otro_idioma as hablaOtroIdioma,
                        p.jefe_de_hogar as jefeDeHogar,
                        p.numero_hijos_menos_18 as numeroHijosMenos18,
                        p.numero_hijos_mas_18 as numeroHijosMas18,
                        p.numero_personas_hogar as numeroPersonasHogar,
                        p.numero_dependientes_menos_18 as numeroDependientesMenos18,
                        p.numero_dependientes_mas_18 as numeroDependientesMas18,
                        p.numero_estudiantes_menos_18 as numeroEstudiantesMenos18,
                        p.numero_estudiantes_mas_18 as numeroEstudiantesMas18,
                        p.numero_personas_discapacidad_menos_18 as numeroPersonasDiscapacidadMenos18,
                        p.numero_personas_discapacidad_mas_18 as numeroPersonasDiscapacidadMas18,
                        p.reciben_atencion_profesional as recibenAtencionProfesional,
                        p.necesitaayudaambito as necesitaAyudaAmbito,
                        p.le_gustaria_estudiar as leGustariaEstudia,
                        i.id as queGustariaEstudiar,
                        p.educacion_especial as educacionEspecial,
                        p.institucion_especial as institucionEspecial,
                        p.practicadeporte as pactricaDeporte, 
                        j.id as queDeportePractica,
                        p.gustariapracticardeporte as gustariaPracticarDeporte,
                        k.id as queDeporteGustariaPractica,
                        p.actividadcultural as actividadCultural,
                        l.id as cualActividadCultural,
                        p.gustariaactividadcultural as gustariaActividadCultural,
                        m.id as queActividadCulturalGustaria,
                        p.tipo_empleo_1 as tipoEmpresa  
                FROM datos_laborales p 
                LEFT JOIN personas_discapacidades a ON p.personas_discapacidad_id = a.id
                LEFT JOIN laborales_inactivos b ON p.laborales_inactivo_id = b.id
                LEFT JOIN grados_instrucciones c ON p.grados_instruccion_id = c.id
                LEFT JOIN especialidades d ON p.area_o_mencion_id = d.id
                LEFT JOIN rangos_dominios f ON p.dominio_de_word_id = f.id
                LEFT JOIN rangos_dominios g ON p.dominio_de_excel_id = g.id
                LEFT JOIN rangos_dominios h ON p.dominio_de_powerpoint_id = h.id
                LEFT JOIN tipo_carreras i ON p.carreras_id = i.id
                LEFT JOIN típo_deporte j ON p.deporte_practica_id = j.id
                LEFT JOIN típo_deporte k ON p.deporte_gustaria_practicar_id = k.id
                LEFT JOIN tipo_actividadcultural l ON p.actividad_cultural_id = l.id
                LEFT JOIN tipo_actividadcultural m ON p.actividadcultural_gustaria_id = m.id
                WHERE a.id = ?", [$id]);

            return response()->json($results);
        /* } catch (\Exception $e) {
            Log::error("Error in getDataLaboral: " . $e->getMessage()); // Log the error
            return response()->json(['error' => 'Failed to retrieve data'], 500); // Return a 500 error
        } */

       /* $sql = "SELECT dl.id, 
                    li.id as idRazonInactividad,
                    dl.activo,
                    gi.id as gradoInstruccion,
                    e.id as areaOMencionId,
                    dl.graduado,
                    dl.estudia_actualmente as estudiaActualmente,
                    dl.institucion,
                    rw.id as word,
                    re.id as excel,
                    rp.id as powerpoint,
                    dl.domina_escritura_braile as dominaEscrituraBraile,
                    dl.domina_lenguaje_de_senas as dominaLenguajeDeSenas,
                    dl.habla_otro_idioma as hablaOtroIdioma,
                    dl.jefe_de_hogar as jefeDeHogar,
                    dl.numero_hijos_menos_18 as numeroHijosMenos18,
                    dl.numero_hijos_mas_18 as numeroHijosMas18,
                    dl.numero_personas_hogar as numeroPersonasHogar,
                    dl.numero_dependientes_menos_18 as numeroDependientesMenos18,
                    dl.numero_dependientes_mas_18 as numeroDependientesMas18,
                    dl.numero_estudiantes_menos_18 as numeroEstudiantesMenos18,
                    dl.numero_estudiantes_mas_18 as numeroEstudiantesMas18,
                    dl.numero_personas_discapacidad_menos_18 as numeroPersonasDiscapacidadMenos18
                FROM datos_laborales dl
                LEFT JOIN laborales_inactivos li ON dl.laborales_inactivo_id = li.id
                LEFT JOIN grados_instrucciones gi ON dl.grados_instruccion_id = gi.id
                LEFT JOIN especialidades e ON dl.area_o_mencion_id = e.id
                LEFT JOIN rangos_dominios rw ON dl.dominio_de_word_id = rw.id
                LEFT JOIN rangos_dominios re ON dl.dominio_de_excel_id = re.id
                LEFT JOIN rangos_dominios rp ON dl.dominio_de_powerpoint_id = rp.id
                WHERE dl.personas_discapacidad_id = ?";

            $datosLaborales = DB::select($sql, [$id]); */
    
    }

    /**
     * Obtener personas para autocompletado
     */
    public function getPersonasForAutocomplete($search)
    {
        $personas = DB::select("
            SELECT DISTINCT p.id as Id,p.cedula as Cedula,p.nombres as Nombres,p.apellidos as Apellidos,o.nombre as sexo,
        DATE_FORMAT(p.fechaNacimiento,'%d/%m/%Y') as FechaNacimiento,p.tipoSangre as TipoSangre,p.registroMedico AS registroMedico,
            p.telefono1 as telefono,f.nombre as etnia,p.perteneceEtnia,t.nombre as documento, 
            m.nombre as pais, n.nombre as estado, r.nombre as municipio
            FROM PwsBackendBundle:PersonasDiscapacidades p 
            left join p.sexoId o left join p.etnia f left join p.tipoCedula t 
            left join p.paisDireccion m left join p.estadoId n 
            left join p.municipioId r  where p.cedula like % ? %", [$search]);
        /* PersonasDiscapacidade::where('nombres', 'like', "%{$search}%")
            ->orWhere('apellidos', 'like', "%{$search}%")
            ->orWhere('cedula', 'like', "%{$search}%")
            ->select('id as Id', 'nombres as Nombres', 'apellidos as Apellidos', 'cedula as Cedula')
            ->limit(10)
            ->get(); */
            
            $dql=" ";

        return response()->json($personas);
    }

    /**
     * Obtener certificado por ID de certificado
     */
    public function getCertificadoByIdCertificado($id)
    {
        $item = $this->obtenerCertificadoPorNumero($id);
        if ($item) {
            return response()->json([$item]);
        } else {
            return response()->json([], 404);
        }
    }

    public function getCertificadoByQrCode($codigoqr)
    {
        return $this->obtenerCertificadoPorQr($codigoqr);
    }

    public function obtenerCertificadoPorNumero($id)
    {
        $tipoSangreCandidates = [];
        if (Schema::hasColumn('personas_discapacidades', 'tiposangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tiposangre, '')";
        }
        if (Schema::hasColumn('personas_discapacidades', 'tipo_sangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tipo_sangre, '')";
        }
        if (Schema::hasColumn('personas_discapacidades', 'tipoSangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tipoSangre, '')";
        }
        if (empty($tipoSangreCandidates)) {
            $tipoSangreColumn = 'NULL';
        } elseif (count($tipoSangreCandidates) === 1) {
            $tipoSangreColumn = $tipoSangreCandidates[0];
        } else {
            $tipoSangreColumn = 'COALESCE(' . implode(', ', $tipoSangreCandidates) . ')';
        }

        $data = DB::select("
            SELECT 
                p.numero_impresiones AS numeroImpresiones,
                p.created_by AS createdBy,
                p.updated_by AS updatedBy,
                DATE_FORMAT(p.created_at,'%Y-%m-%d') AS createdAt,
                DATE_FORMAT(p.updated_at,'%Y-%m-%d') AS updatedAt,
                p.id AS id,
                p.url_foto AS url_foto,
                p.numero_historia_medica AS numero_historia_medica,
                b.id AS codigoMedico,
                b.nombres AS nombreMedico,
                b.numero_registro_medico AS RegistroMedico,
                p.numero_folio AS numero_folio,
                DATE_FORMAT(p.fecha_emision,'%d/%m/%Y') AS fechaEmision,
                DATE_FORMAT(p.fecha_vencimiento,'%d/%m/%Y') AS fechaVencimiento,
                p.extravio_id,
                c.numero_certificado AS numero_certificado,
                a.cedula AS Cedula,
                a.nombres AS Nombres,
                a.apellidos AS Apellidos,
                a.id AS personaId,
                o.nombre AS Sexo,
                DATE_FORMAT(a.fecha_nacimiento,'%d/%m/%Y') AS FechaNacimiento,
                {$tipoSangreColumn} AS TipoSangre,
                a.telefono1 AS telefono,
                f.nombre AS etnia,
                a.pertenece_etnia,
                t.nombre AS documento,
                COALESCE((
                    SELECT GROUP_CONCAT(ta.nombre SEPARATOR ', ')
                    FROM personadiscapacidad_alergia pda
                    INNER JOIN tipo_alergia ta ON pda.alergias = ta.id
                    WHERE pda.personaid = a.id
                ), 'Ningun Componente') AS Alergia,
                p.codigoqr
            FROM personas_certificadas p 
            INNER JOIN personas_discapacidades a ON p.personas_discapacidad_id = a.id
            LEFT JOIN medicos b ON p.medico_id = b.id
            INNER JOIN certificados c ON p.numero_certificado = c.numero_certificado
            LEFT JOIN sexos o ON a.sexo_id = o.id
            LEFT JOIN etnia f ON a.etnia_id = f.id
            LEFT JOIN tipos_cedulas t ON a.tipos_cedula_id = t.id
            WHERE p.id = ?
                AND p.deleted_at IS NULL
                AND a.deleted_at IS NULL
        ", [$id]);

        foreach ($data as &$item) {
            if (!empty($item->url_foto)) {
                $item->file_name = $item->url_foto;
                $item->url_foto = $this->buildPcdPhotoUrl($item->url_foto);
            }
            if (!empty($item->codigoqr)) {
                $item->qr_base64 = $this->generateQrBase64($item->codigoqr);
            } else {
                $item->qr_base64 = null;
            }
            return $item;
        }

        return null;
    }

    public function obtenerCertificadoPorQr($codigoqr)
    {
        $tipoSangreCandidates = [];
        if (Schema::hasColumn('personas_discapacidades', 'tiposangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tiposangre, '')";
        }
        if (Schema::hasColumn('personas_discapacidades', 'tipo_sangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tipo_sangre, '')";
        }
        if (Schema::hasColumn('personas_discapacidades', 'tipoSangre')) {
            $tipoSangreCandidates[] = "NULLIF(a.tipoSangre, '')";
        }
        if (empty($tipoSangreCandidates)) {
            $tipoSangreColumn = 'NULL';
        } elseif (count($tipoSangreCandidates) === 1) {
            $tipoSangreColumn = $tipoSangreCandidates[0];
        } else {
            $tipoSangreColumn = 'COALESCE(' . implode(', ', $tipoSangreCandidates) . ')';
        }

        $data = DB::select("
            SELECT 
                p.numero_impresiones AS numeroImpresiones,
                p.created_by AS createdBy,
                p.updated_by AS updatedBy,
                DATE_FORMAT(p.created_at,'%Y-%m-%d') AS createdAt,
                DATE_FORMAT(p.updated_at,'%Y-%m-%d') AS updatedAt,
                p.id AS id,
                p.url_foto AS urlFoto,
                p.numero_historia_medica AS numeroHistoriaMedica,
                b.id AS codigoMedigo,
                b.nombres AS nombreMedico,
                b.numero_registro_medico AS RegistroMedico,
                p.numero_folio AS numeroFolio,
                DATE_FORMAT(p.fecha_emision,'%d/%m/%Y') AS fechaEmision,
                DATE_FORMAT(p.fecha_vencimiento,'%d/%m/%Y') AS fechaVencimiento,
                p.extravio_id,
                c.numero_certificado AS numeroCertificado,
                a.cedula AS Cedula,
                a.nombres AS Nombres,
                a.apellidos AS Apellidos,
                a.id AS personaId,
                o.nombre AS Sexo,
                DATE_FORMAT(a.fecha_nacimiento,'%d/%m/%Y') AS FechaNacimiento,
                {$tipoSangreColumn} AS TipoSangre,
                a.telefono1 AS telefono,
                f.nombre AS etnia,
                a.pertenece_etnia AS perteneceEtnia,
                t.nombre AS documento,
                COALESCE((
                    SELECT GROUP_CONCAT(ta.nombre SEPARATOR ', ')
                    FROM personadiscapacidad_alergia pda
                    INNER JOIN tipo_alergia ta ON pda.alergias = ta.id
                    WHERE pda.personaid = a.id
                ), 'Ningun Componente') AS Alergia,
                p.codigoqr
            FROM personas_certificadas p 
            INNER JOIN personas_discapacidades a ON p.personas_discapacidad_id = a.id
            LEFT JOIN medicos b ON p.medico_id = b.id
            INNER JOIN certificados c ON p.numero_certificado = c.numero_certificado
            LEFT JOIN sexos o ON a.sexo_id = o.id
            LEFT JOIN etnia f ON a.etnia_id = f.id
            LEFT JOIN tipos_cedulas t ON a.tipos_cedula_id = t.id
            WHERE p.codigoqr = ?
                AND p.deleted_at IS NULL
                AND a.deleted_at IS NULL
        ", [$codigoqr]);

        // Normalizar rutas de foto al igual que en los demás endpoints
        foreach ($data as &$item) {
            if (!empty($item->urlFoto)) {
                $item->file_name = $item->urlFoto;
                $item->urlFoto = $this->buildPcdPhotoUrl($item->urlFoto);
            }
            if (!empty($item->codigoqr)) {
                $item->qr_base64 = $this->generateQrBase64($item->codigoqr);
            } else {
                $item->qr_base64 = null;
            }
        }

        return response()->json($data);
    }
 /**
     * Obtener lista de certificados con paginación server-side
     */
    public function getCerfificados(Request $request)
    {
        $startTime = microtime(true);
        
        $page = (int) $request->get('page', 1);
        $pageSize = (int) $request->get('pageSize', 100);
        $offset = ($page - 1) * $pageSize;
        
        // Obtener total solo en la primera página (usar caché de aplicación)
        $cacheKey = 'certificados_total_count';
        if ($page === 1) {
            $totalCount = \Cache::remember($cacheKey, 300, function() {
                return DB::selectOne("
                    SELECT COUNT(*) as total
                    FROM personas_certificadas 
                    WHERE deleted_at IS NULL
                ")->total;
            });
        } else {
            $totalCount = \Cache::get($cacheKey, 0);
        }
        
        $countTime = microtime(true);
        
        // Obtener datos paginados
        $data = DB::select("
            SELECT 
                p.id as Codigo,
                CONCAT('D-',c.numero_certificado) as Certificado,
                a.cedula as Cedula,
                a.nombres as Nombres,
                a.apellidos as Apellidos
            FROM personas_certificadas p 
            INNER JOIN personas_discapacidades a ON p.personas_discapacidad_id = a.id
            INNER JOIN certificados c ON p.id = c.personas_certificadas_id
            WHERE p.deleted_at IS NULL
            ORDER BY p.id DESC
            LIMIT ? OFFSET ?
        ", [$pageSize, $offset]);

        $queryTime = microtime(true);
        
        \Log::info('getCerfificados timing', [
            'page' => $page,
            'count_ms' => round(($countTime - $startTime) * 1000),
            'query_ms' => round(($queryTime - $countTime) * 1000),
            'total_ms' => round(($queryTime - $startTime) * 1000)
        ]);

        return response()->json([
            'data' => $data,
            'totalCount' => $totalCount,
            'page' => $page,
            'pageSize' => $pageSize
        ]);
    }

    /**
     * Buscar certificados
     */
    public function getCerfificadosBySearh($search)
    {
        $data = DB::select("
            SELECT 
                p.id as Codigo,
                CONCAT('D-',c.numero_certificado) as Certificado,
                a.cedula as Cedula,
                a.nombres as Nombres,
                a.apellidos as Apellidos
            FROM personas_certificadas p 
            INNER JOIN personas_discapacidades a ON p.personas_discapacidad_id = a.id
            INNER JOIN certificados c ON p.id = c.personas_certificadas_id
            WHERE p.deleted_at IS NULL
            AND a.deleted_at IS NULL
            AND (
                    a.nombres LIKE ? 
                    OR a.apellidos LIKE ?
                    OR a.cedula LIKE ?
                    OR c.numero_certificado LIKE ?
            )
            ORDER BY p.id DESC
            LIMIT 50
        ", ["%{$search}%", "%{$search}%", "%{$search}%", "%{$search}%"]);

        return response()->json($data);
    }

    private function getDisplayUserName(): string
    {
        $user = Auth::user();
        if (!$user) {
            return '';
        }

        return $user->username
            ?? $user->email
            ?? (string) Auth::id();
    }

    /**
     * Registrar certificado
     */
    public function postDataCerticar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idpersona' => 'required|exists:personas_discapacidades,id',
            'folio' => 'nullable',
            'fechaemision' => 'nullable',
            'fechavencimiento' => 'nullable',
            'jornada' => ['required', function($attribute, $value, $fail) {
                $jornadaId = is_array($value) ? ($value['id'] ?? null) : $value;
                if (!$jornadaId || !DB::table('jornadas')->where('id', $jornadaId)->exists()) {
                    $fail('La jornada seleccionada no existe.');
                }
            }],
            'snapshotData' => 'nullable|string',
            'url' => 'nullable|string'
        ]);
        //return response()->json($request->all());

        if ($validator->fails()) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Error de validación',
                        'errores' => $validator->errors()
                    ]
                ]
            ], 400);
        }

        try {
            DB::beginTransaction();

            $jornadaId = is_array($request->jornada) ? ($request->jornada['id'] ?? null) : $request->jornada;
            $fechaEmision = $request->fechaemision;
            $fechaVencimiento = $request->fechavencimiento;

            $fechaEmision = $this->parseFechaFlexible($fechaEmision);
            $fechaVencimiento = $this->parseFechaFlexible($fechaVencimiento);

            // Blindaje: si las fechas siguen siendo null, asignar valores por defecto
            if (!$fechaEmision) {
                $fechaEmision = now()->format('Y-m-d');
            }
            if (!$fechaVencimiento) {
                $fechaVencimiento = now()->addYears(10)->format('Y-m-d');
            }

            // Blindaje QR: generar un código suficientemente aleatorio y verificar colisiones
            // (sin depender de UNIQUE en BD)
            $codigoQr = $this->generateUniqueCodigoQr((int) $request->idpersona);

            $personaCertificada = DB::table('personas_certificadas')->insertGetId([
                'personas_discapacidad_id'   => $request->idpersona,
                'numero_folio'               => $request->folio ?? null,
                'fecha_emision'              => $fechaEmision,
                'fecha_vencimiento'          => $fechaVencimiento,
                'jornada_id'                 => $jornadaId,
                'impreso'                    => 1,
                'numero_impresiones'         => 1,
                'created_at'                 => now(),
                'created_by'                 => $this->getDisplayUserName(),
                'updated_at'                 => now(),
                'updated_by'                 => $this->getDisplayUserName(),
                'codigoqr'                   => $codigoQr,
            ]);

            if (!$personaCertificada) {
                throw new \Exception('Error al crear el registro en personas_certificadas');
            }

            // Manejar la foto si existe
            if ($request->has('snapshotData') && !empty($request->snapshotData)) {
                $url = $this->uploadFile($request->snapshotData, $request->idpersona);
                DB::table('personas_certificadas')
                    ->where('id', $personaCertificada)
                    ->update(['url_foto' => $url]);
            } elseif ($request->has('url')) {
                DB::table('personas_certificadas')
                    ->where('id', $personaCertificada)
                    ->update(['url_foto' => $request->url]);
            }

            // Crear registro en certificados
            $certificadoId = DB::table('certificados')->insertGetId([
                'personas_certificadas_id' => $personaCertificada,
                'numero_certificado' => $this->generateCertificateNumber()
            ]);

            if (!$certificadoId) {
                throw new \Exception('Error al crear el registro en certificados');
            }

            // Actualizar el número de certificado en personas_certificadas
            DB::table('personas_certificadas')
                ->where('id', $personaCertificada)
                ->update(['numero_certificado' => $certificadoId]);

            // Importante: la certificacion no debe mutar las discapacidades del PCD.
            // El registro/edicion de discapacidades se gestiona en PersonaDiscapacidadApiController.
            // Reinsertarlas aqui generaba duplicados al certificar/reimprimir.

            

            // Obtener la URL absoluta de la foto
            $urlFoto = null;
            $foto = DB::table('personas_certificadas')->where('id', $personaCertificada)->value('url_foto');
            if (!empty($foto)) {
                $urlFoto = $this->buildPcdPhotoUrl($foto);
            }

            // Generar el QR en base64 usando función reutilizable
            $codigoQr = DB::table('personas_certificadas')->where('id', $personaCertificada)->value('codigoqr');
            $qr_base64 = $this->generateQrBase64($codigoQr);

            DB::commit();

            // Provisionar usuario (fos_user) automáticamente para la persona certificada
            try {
                $this->pcdProvisioner->provisionForPersonaId((int) $request->idpersona, true);
            } catch (\Throwable $userEx) {
                // No afectar el flujo principal; solo registrar
                \Log::warning('No se pudo crear usuario automático para PCD: ' . $userEx->getMessage());
            }

            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-success',
                    'mensaje' => [
                        'msg' => 'Registro Creado',
                        'certificado' => $certificadoId,
                        'url' => $urlFoto,
                        'qr_base64' => $qr_base64
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error en postDataCerticar: ' . $e->getMessage());
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Error en la creación',
                        'error' => $e->getMessage()
                    ]
                ]
            ], 500);
        }
    }

    private function generateCertificateNumber()
    {
        // Debe ejecutarse dentro de una transacción para que lockForUpdate tenga efecto.
        $lastCertificate = DB::table('certificados')
            ->select('numero_certificado')
            ->orderBy('numero_certificado', 'desc')
            ->lockForUpdate()
            ->first();
            
        $nextNumber = $lastCertificate ? intval($lastCertificate->numero_certificado) + 1 : 1;
        return str_pad($nextNumber, 8, '0', STR_PAD_LEFT);
    }

    /**
     * Actualizar certificado
     */
    public function putDataCerticar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:personas_certificadas,id',
            'folio' => 'nullable',
            'fechaemision' => 'nullable',
            'fechavencimiento' => 'nullable',
            'jornada' => ['required', function($attribute, $value, $fail) {
                $jornadaId = is_array($value) ? ($value['id'] ?? null) : $value;
                if (!$jornadaId || !DB::table('jornadas')->where('id', $jornadaId)->exists()) {
                    $fail('La jornada seleccionada no existe.');
                }
            }],
            'snapshotData' => 'nullable|string',
            'url' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            // Siempre devolver el mismo formato de respuesta
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Error de validación',
                        'errores' => $validator->errors()
                    ]
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        try {
            DB::beginTransaction();

            $personaCertificada = PersonasCertificada::find($request->id);
            $jornadaId = is_array($request->jornada) ? ($request->jornada['id'] ?? null) : $request->jornada;
            $fechaEmision = $request->fechaemision;
            $fechaVencimiento = $request->fechavencimiento;

            $fechaEmision = $this->parseFechaFlexible($fechaEmision);
            $fechaVencimiento = $this->parseFechaFlexible($fechaVencimiento);

            // Blindaje: si las fechas siguen siendo null, asignar valores por defecto
            if (!$fechaEmision) {
                $fechaEmision = now()->format('Y-m-d');
            }
            if (!$fechaVencimiento) {
                $fechaVencimiento = now()->addYears(10)->format('Y-m-d');
            }

            $personaCertificada->numero_folio = $request->folio ?? null;
            $personaCertificada->fecha_emision = $fechaEmision;
            $personaCertificada->fecha_vencimiento = $fechaVencimiento;
            $personaCertificada->jornada_id = $jornadaId;
            $personaCertificada->numero_impresiones = $personaCertificada->numero_impresiones + 1;
            $personaCertificada->updated_at = now();
            $personaCertificada->updated_by = Auth::user()->username ?? '';

            // Blindaje QR: si viene vacío o está duplicado con otro registro, regenerar.
            $needsNewQr = empty($personaCertificada->codigoqr);
            if (!$needsNewQr) {
                $dup = DB::table('personas_certificadas')
                    ->where('codigoqr', $personaCertificada->codigoqr)
                    ->where('id', '!=', $personaCertificada->id)
                    ->exists();
                $needsNewQr = $dup;
            }
            if ($needsNewQr) {
                $personaCertificada->codigoqr = $this->generateUniqueCodigoQr((int) $personaCertificada->personas_discapacidad_id, (int) $personaCertificada->id);
            }

            // Manejar imagen
            if ($request->has('snapshotData') && !empty($request->snapshotData)) {
                $url = $this->uploadFile($request->snapshotData, $request->idpersona);
                $personaCertificada->url_foto = $url;
            } elseif ($request->has('url')) {
                $personaCertificada->url_foto = $request->url;
            }

            $personaCertificada->save();

            // Obtener la URL absoluta de la foto actualizada
            $urlFoto = null;
            $foto = $personaCertificada->url_foto;
            if (!empty($foto)) {
                $urlFoto = $this->buildPcdPhotoUrl($foto);
            }

            // Generar el QR en base64
            $qr_base64 = null;
            if (!empty($personaCertificada->codigoqr)) {
                $qr_base64 = $this->generateQrBase64($personaCertificada->codigoqr);
            }

            DB::commit();

            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-success',
                    'mensaje' => [
                        'msg' => 'Registro Actualizado',
                        'id' => $personaCertificada->id,
                        'url' => $urlFoto,
                        'qr_base64' => $qr_base64
                    ]
                ]
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            DB::rollBack();
            // Siempre devolver el mismo formato de respuesta de error
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Error en la actualización',
                        'error' => $e->getMessage()
                    ]
                ]
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function postDataReenviar(Request $request)
    {
        // Rate limit básico por IP para evitar abuso/spam/enumeración.
        $rateKey = 'certificar:reenviar:' . sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Demasiados intentos. Espere unos minutos e intente nuevamente.'
                    ]
                ]
            ], Response::HTTP_TOO_MANY_REQUESTS);
        }
        RateLimiter::hit($rateKey, 600);

        $validator = Validator::make($request->all(), [
            'numerocertificado' => 'required|exists:certificados,numero_certificado'
        ]);

        if ($validator->fails()) {
            // Si el error es por exists, mostrar mensaje personalizado
            $errors = $validator->errors();
            if ($errors->has('numerocertificado') && in_array('validation.exists', $errors->get('numerocertificado'))) {
                return response()->json([
                    [
                        'mensajeTipo' => 'alert alert-danger',
                        'mensaje' => [
                            'msg' => 'Usted no posee certificado que pueda ser enviado a su correo electrónico'
                        ]
                    ]
                ], Response::HTTP_NOT_FOUND);
            }
            // Otro error de validación
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Debe ingresar un número de certificado válido.'
                    ]
                ]
            ], Response::HTTP_BAD_REQUEST);
        }

        try {
            // Bloqueo de reenvío: buscar último reenvío para este certificado y correo
            $bloqueoMinutos = 3;
            $ultimoReenvio = DB::table('certificados_reenvios')
                ->where('numero_certificado', $request->numerocertificado)
                ->where('correo', '!=', null)
                ->orderBy('created_at', 'desc')
                ->first();
            if ($ultimoReenvio) {
                $minutosTranscurridos = now()->diffInMinutes($ultimoReenvio->created_at);
                if ($minutosTranscurridos < $bloqueoMinutos) {
                    $espera = $bloqueoMinutos - $minutosTranscurridos;
                    return response()->json([
                        [
                            'mensajeTipo' => 'alert alert-danger',
                            'mensaje' => [
                                'msg' => 'Debe esperar ' . ($espera > 0 ? $espera : 1) . ' minutos antes de reenviar el correo nuevamente.'
                            ]
                        ]
                    ], Response::HTTP_TOO_MANY_REQUESTS);
                }
            }
            $data = DB::select("SELECT 
                                    p.id,
                                    p.url_foto,
                                    p.numero_historia_medica,
                                    b.id as codigoMedico,
                                    b.nombres as nombreMedico,
                                    b.numero_registro_medico as RegistroMedico,
                                    p.numero_folio,
                                    DATE_FORMAT(p.fecha_emision,'%d/%m/%Y') as fechaEmision,
                                    DATE_FORMAT(p.fecha_vencimiento,'%d/%m/%Y') as fechaVencimiento,
                                    p.extravio_id,
                                    c.numero_certificado,
                                    a.cedula as Cedula,
                                    a.nombres as Nombres,
                                    a.apellidos as Apellidos,
                                    a.id as personaId,
                                    o.nombre as Sexo,
                                    DATE_FORMAT(a.fecha_nacimiento,'%d/%m/%Y') as FechaNacimiento,
                                    a.tiposangre as TipoSangre,
                                    a.telefono1 as telefono,
                                    f.nombre as etnia,
                                    a.pertenece_etnia,
                                    t.nombre as documento,
                                    a.correo_electronico
                                FROM personas_certificadas p 
                                INNER JOIN personas_discapacidades a ON p.personas_discapacidad_id = a.id
                                LEFT JOIN medicos b ON p.medico_id = b.id
                                INNER JOIN certificados c ON p.numero_certificado = c.numero_certificado
                                LEFT JOIN sexos o ON a.sexo_id = o.id
                                LEFT JOIN etnia f ON a.etnia_id = f.id
                                LEFT JOIN tipos_cedulas t ON a.tipos_cedula_id = t.id
                                WHERE p.deleted_at IS NULL AND c.numero_certificado = ?", [$request->numerocertificado]);

            //return response()->json($data, Response::HTTP_OK);

            if (count($data) > 0) {
                $certificado = $data[0];
                
                // Validar que el correo electrónico exista y no sea null o vacío
                if (empty($certificado->correo_electronico) || trim($certificado->correo_electronico) === '') {
                    return response()->json([
                        [
                            'mensajeTipo' => 'alert alert-danger',
                            'mensaje' => [
                                'msg' => 'El certificado no tiene un correo electrónico registrado. Por favor, contacte al administrador para actualizar su información de contacto.'
                            ]
                        ]
                    ], Response::HTTP_BAD_REQUEST);
                }
                
                // Validar que el correo sea válido
                if (!filter_var($certificado->correo_electronico, FILTER_VALIDATE_EMAIL)) {
                    return response()->json([
                        [
                            'mensajeTipo' => 'alert alert-danger',
                            'mensaje' => [
                                'msg' => 'El correo electrónico registrado no es válido. Por favor, contacte al administrador para actualizar su información de contacto.'
                            ]
                        ]
                    ], Response::HTTP_BAD_REQUEST);
                }
                
                // URL base del front para imprimir; usa env PRINT_URL con fallback que incluye /app/#!/
                $frontendUrl = config('app.url_print', env('PRINT_URL', 'https://app.conapdis.gob.ve:8087/app/#!/'));
                Mail::send('emails.reenvio_certificado', [
                    'certificado' => $certificado,
                    'frontendUrl' => $frontendUrl
                ], function($message) use ($certificado) {
                    $message->to($certificado->correo_electronico)
                        ->subject('Reenvio de Certificado de Discapacidad - Conapdis');
                });
                // Registrar el reenvío
                DB::table('certificados_reenvios')->insert([
                    'numero_certificado' => $request->numerocertificado,
                    'correo' => $certificado->correo_electronico,
                    'created_at' => now(),
                ]);
                return response()->json([
                    [
                        'mensajeTipo' => 'alert alert-success',
                        'mensaje' => [
                            'msg' => 'Correo enviado correctamente a ' . $certificado->correo_electronico
                        ]
                    ]
                ], Response::HTTP_OK);
            } else {
                return response()->json([
                    [
                        'mensajeTipo' => 'alert alert-danger',
                        'mensaje' => [
                            'msg' => 'No se encontró certificado para reenviar.'
                        ]
                    ]
                ], Response::HTTP_NOT_FOUND);
            }
        } catch (\Exception $e) {
            \Log::error('Error general en postDataReenviar', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Existe un problema de conexión a Internet o con el servidor SMTP',
                        'error' => $e->getMessage()
                    ]
                ]
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    

    public function downloadPdf($id)
    {
        if (request()->isMethod('OPTIONS')) {
            return response()->json('', 200)
                ->header('Access-Control-Allow-Origin', 'http://localhost:8000')
                ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With')
                ->header('Access-Control-Allow-Credentials', 'true');
        }

        try {
            \Log::info('Intentando descargar PDF para certificado ID: ' . $id);
            
            // Obtener el certificado con todos los datos necesarios
            $certificado = DB::table('certificados as c')
                ->join('personas_certificadas as pc', 'c.personas_certificadas_id', '=', 'pc.id')
                ->join('personas_discapacidades as pd', 'pc.personas_discapacidad_id', '=', 'pd.id')
                ->join('sexos as s', 'pd.sexo_id', '=', 's.id')
                ->select(
                    'c.numero_certificado',
                    'pc.fecha_emision',
                    'pc.fecha_vencimiento',
                    'pc.url_foto',
                    'pd.id as personas_discapacidad_id',
                    'pd.nombres',
                    'pd.apellidos',
                    'pd.cedula',
                    'pd.fecha_nacimiento',
                    's.nombre as sexo',
                    'pd.telefono1 as telefono'
                )
                ->where('c.numero_certificado', $id)
                ->first();
            
            if (!$certificado) {
                \Log::error('Certificado no encontrado para ID: ' . $id);
                return response()->json([
                    [
                        'mensajeTipo' => 'alert alert-danger',
                        'mensaje' => [
                            'error' => 'Certificado no encontrado'
                        ]
                    ]
                ], Response::HTTP_NOT_FOUND)
                ->header('Access-Control-Allow-Origin', 'http://localhost:8000')
                ->header('Access-Control-Allow-Credentials', 'true');
            }

            // Obtener las discapacidades
            $discapacidades = DB::table('personas_discapacidades_tipos_discapacidades as pdt')
                ->join('grados_discapacidades as gd', 'pdt.grado_discapacidad_id', '=', 'gd.id')
                ->join('tipos_discapacidades as td', 'pdt.tipos_discapacidad_id', '=', 'td.id')
                ->join('localizacion as l', 'pdt.localizacion_id', '=', 'l.id')
                ->join('tipos_discapacidad_especifica as tde', 'pdt.tipos_discapacidad_especifica_id', '=', 'tde.id')
                ->join('tipos_discapacidad_general as tdg', 'pdt.tipos_discapacidad_general_id', '=', 'tdg.id')
                ->select(
                    'gd.nombre as valorGradosDiscapacidades',
                    'td.nombre as TipoDiscapacidad',
                    'l.nombre as localizacion',
                    'tde.nombre as especifica',
                    'tdg.nombre as general'
                )
                ->where('pdt.personas_discapacidad_id', $certificado->personas_discapacidad_id)
                ->get()
                ->toArray();

            // Convertir el certificado a array y agregar las discapacidades
            $certificadoData = (array)$certificado;
            $certificadoData['discapacidades'] = $discapacidades;

            \Log::info('Datos del certificado:', $certificadoData);
            \Log::info('Generando PDF para certificado: ' . $certificadoData['numero_certificado']);
            
            $pdf = $this->pdfService->generatePdf($certificadoData);

            if (!$pdf) {
                \Log::error('Error al generar el PDF');
                return response()->json([
                    [
                        'mensajeTipo' => 'alert alert-danger',
                        'mensaje' => [
                            'error' => 'Error al generar el PDF'
                        ]
                    ]
                ], Response::HTTP_INTERNAL_SERVER_ERROR)
                ->header('Access-Control-Allow-Origin', 'http://localhost:8000')
                ->header('Access-Control-Allow-Credentials', 'true');
            }

            return $pdf->download('certificado.pdf');
        } catch (\Exception $e) {
            \Log::error('Error en downloadPdf: ' . $e->getMessage());
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'error' => 'Error al generar el PDF: ' . $e->getMessage()
                    ]
                ]
            ], Response::HTTP_INTERNAL_SERVER_ERROR)
            ->header('Access-Control-Allow-Origin', 'http://localhost:8000')
            ->header('Access-Control-Allow-Credentials', 'true');
        }
    }

        /**
     * Genera un código QR en base64 dado un código QR
     */
    private function generateQrBase64($codigoQr)
    {
        if (empty($codigoQr)) {
            return null;
        }
        $baseUrl = config('app.url') ?? url('/');
        $baseUrl = rtrim($baseUrl, '/');
        $qrUrl = $baseUrl . '/certificar/personas/certificados/byqr/' . $codigoQr;
        $qr = new \Endroid\QrCode\QrCode($qrUrl);
        $qr->setEncoding('UTF-8');
        $qr->setErrorCorrectionLevel('high');
        $qr->setSize(200);
        $qr->setMargin(0);
        $qr->setForegroundColor(['r' => 0, 'g' => 0, 'b' => 0, 'a' => 0]);
        $qr->setBackgroundColor(['r' => 255, 'g' => 255, 'b' => 255, 'a' => 0]);
        $qrPng = $qr->writeString();
        return base64_encode($qrPng);
    }

    public function descargarPdfPublico($id)
    {
        try {
            $certificado = $this->obtenerCertificadoPorNumero($id);
            $discapacidades = $this->getDiscapacidades($certificado->personaId);
            if (!is_object($certificado) || !isset($certificado->numero_certificado)) {
                \Log::error('Certificado no encontrado o inválido para ID: ' . $id);
                return response('Certificado no encontrado', 404);
            }
               //dd($discapacidades);
          //  dd($certificado, $certificado->url_foto);
            $pdf = \PDF::loadView('certificados.publico', [
                'certificado' => $certificado,
                'discapacidades' => $discapacidades,
                // 'fotoBase64' => $fotoBase64,
            ]);
         
            \Log::info('PDF generado para certificado: ' . $certificado->numero_certificado);
            //return $pdf->download('certificado_' . $certificado->numero_certificado . '.pdf');
            return $pdf->stream('certificado_' . $certificado->numero_certificado . '.pdf');

        } catch (\Exception $e) {
            \Log::error('Error en descargarPdfPublico: ' . $e->getMessage());
            return response('Error al generar el PDF', 500);
        }
    }
    
}

