<?php


namespace App\Helpers;

use DB;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use App\Models\Busine;
use App\Models\Setting;
use App\Helpers\Utilities;
use App\Models\BusineUser;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use App\Models\DocumentBussine;
use App\Models\InspectionRequest;
use App\Models\DocumentRequirement;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\InspectionRequestUser;
use Illuminate\Support\Facades\Storage;

class Utilities
{
    public static function roleConect()
    {
        /* $role_user =  
        DB::table('role_user')->where('user_id', Auth::user()->id)->first(); */

    return Auth::check() ? Role::find(Auth::user()->role_id) : null;
    }

    /* public static function busineStatus()
    {
        //$busine = Auth::user()->busine; 
        $busineStatus = [];
        $busineUser = BusineUser::where('user_id', Auth::user()->id)->first();
        
        if($busineUser){
            $busineStatus = Busine::find($busineUser->busine_id)->busineStatus()->orderBy('id', 'desc')->first();
        }
         
        if($busineStatus){
            return $busineStatus->title;
        }
        
        return false;
        
    } */

    public static function validateAllDocumentsUpload($busine_id)
    {
        $docRequerimentIds = DocumentRequirement::where('is_active', 1)->where('is_required', 1)->pluck('id')->toArray();

        $countRequeriments = count($docRequerimentIds);

        $documentBuss   =   DocumentBussine::whereIn('document_requirement_id', $docRequerimentIds)
                                            ->where('bussine_id', $busine_id)
                                            ->where('status', 'approved')
                                            ->get();

        if($countRequeriments == $documentBuss->count()){
            return true;
        }else{
            return false;
        }

    }

    public static function busineForInspectorAsigned()
    {
        $inspectionRequestUser = InspectionRequestUser::where('user_id', Auth::user()->id)->whereNull('deleted_at')->pluck('inspection_request_id')->toArray();
        
        $inspectionRequest = InspectionRequest::whereIn('id', $inspectionRequestUser)->pluck('bussine_id')->toArray(); 

        return $inspectionRequest;
    }

    /**
     * Obtener un valor de configuración desde la tabla settings con caché y tipado básico.
     * - default: valor a devolver si no existe la clave
     * - Descifra si tiene prefijo {ENC}
     * - Si el contenido luce como JSON (empieza con { o [), intenta decodificar
     */
    public static function get(string $key, $default = null)
    {
        $key = trim($key);
        if ($key === '') return $default;

        $cacheKey = "settings:" . $key;

        $raw = Cache::rememberForever($cacheKey, function () use ($key) {
            $row = Setting::where('setting_key', $key)->first(['setting_value']);
            return $row?->setting_value;
        });

        if ($raw === null) return $default;

        // Desencriptar si aplica
        if (is_string($raw) && str_starts_with($raw, '{ENC}')) {
            $cipher = substr($raw, 5);
            try {
                $raw = Crypt::decryptString($cipher);
            } catch (\Throwable $e) {
                Log::warning("No se pudo descifrar setting '{$key}': " . $e->getMessage());
                return $default;
            }
        }

        // Intentar decodificar JSON sólo si parece JSON
        if (is_string($raw)) {
            $trim = ltrim($raw);
            if ($trim !== '' && (str_starts_with($trim, '{') || str_starts_with($trim, '['))) {
                try {
                    $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
                    return $decoded;
                } catch (\Throwable $e) {
                    // No es JSON válido, devolver tal cual
                }
            }
        }

        return $raw;
    }

    /**
     * Guardar un valor en settings con soporte para cifrado (opcional por convención) y limpieza de caché.
     * - Arrays/objetos se guardan como JSON.
     * - Claves sensibles (por convención) se guardan cifradas con prefijo {ENC}
     */
    public static function set(string $key, $value)
    {
        $key = trim($key);
        if ($key === '') {
            throw new \InvalidArgumentException('Setting key no puede ser vacía');
        }

        $toStore = self::prepareForStorage($key, $value);

        Setting::updateOrCreate(
            [ 'setting_key' => $key ],
            [ 'setting_value' => $toStore ]
        );

        Cache::forget('settings:' . $key);

        return true;
    }

    /**
     * Determina si una clave es sensible (debe cifrarse)
     */
    protected static function isSensitiveKey(string $key): bool
    {
        $k = Str::of($key)->lower();
        $patterns = [
            '/(^|\.)secret($|\.)/i',
            '/(^|\.)token($|\.)/i',
            '/(^|\.)password($|\.)/i',
            '/^app\.key$/i',
        ];
        foreach ($patterns as $re) {
            if (preg_match($re, (string)$k)) return true;
        }
        return false;
    }

    /**
     * Prepara el valor para almacenamiento: JSON si aplica y cifrado si es sensible.
     */
    protected static function prepareForStorage(string $key, $value): string
    {
        // Normalizar a string (JSON para estructuras)
        if (is_array($value) || is_object($value)) {
            $string = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } elseif (is_bool($value)) {
            $string = $value ? 'true' : 'false';
        } elseif ($value === null) {
            $string = '';
        } else {
            $string = (string) $value;
        }

        if (self::isSensitiveKey($key) && $string !== '') {
            try {
                return '{ENC}' . Crypt::encryptString($string);
            } catch (\Throwable $e) {
                Log::error("No se pudo cifrar setting '{$key}': " . $e->getMessage());
                // Como fallback, almacenar en claro para no romper flujo
            }
        }

        return $string;
    }

    /** Conveniencias tipadas sin lanzar excepciones */
    public static function getString(string $key, ?string $default = null): ?string
    {
        $v = self::get($key, $default);
        return is_scalar($v) ? (string)$v : $default;
    }

    public static function getInt(string $key, ?int $default = null): ?int
    {
        $v = self::get($key, $default);
        if (is_int($v)) return $v;
        if (is_numeric($v)) return (int)$v;
        return $default;
    }

    public static function getBool(string $key, ?bool $default = null): ?bool
    {
        $v = self::get($key, $default);
        if (is_bool($v)) return $v;
        if (is_string($v)) {
            $lv = Str::of($v)->lower()->value();
            if (in_array($lv, ['1','true','yes','on'], true)) return true;
            if (in_array($lv, ['0','false','no','off'], true)) return false;
        }
        if (is_numeric($v)) return ((int)$v) === 1;
        return $default;
    }
    
    public static function prepareListSucces($mensaje){
        //"mensajeTipo"=>"alert alert-success",
        $listCode[]=array("mensaje"=>$mensaje);
       
        return json_encode($listCode);
    }

    /**
     * Resolve a Role by a stable application code using Settings as indirection.
     * This decouples code from human-editable fields like title/slug.
     *
     * Flow:
     *  - Try settings key role_code.{code} -> role_id
     *  - If missing, try to find by name or slug matching the code (once), then persist mapping in settings.
     */
    public static function resolveRoleByCode(string $code): ?Role
    {
        $normCode = trim(Str::of($code)->lower());
        $settingKey = "role_code." . $normCode;

        $roleId = self::get($settingKey);
        if ($roleId) {
            $role = Role::find($roleId);
            if ($role) {
                return $role;
            }
        }

        // Fallback: first run or mapping stale. Try lookup by immutable-ish fields.
        $role = Role::whereRaw('LOWER(name) = ?', [$normCode])
            ->orWhereRaw('LOWER(slug) = ?', [$normCode])
            ->first();

        if ($role) {
            // Persist mapping for stability going forward
            self::set($settingKey, (string) $role->id);
            return $role;
        }

        return null;
    }

    /**
     * Check if a given user (or current user) has a role identified by an application code.
     * Accepts a single code or an array of codes; returns true if any matches.
     */
    public static function userIsRole(string|array $roleCode, ?User $user = null): bool
    {
        $user = $user ?: Auth::user();
        if (!$user) return false;

        $codes = (array) $roleCode;
        foreach ($codes as $code) {
            $role = self::resolveRoleByCode($code);
            if ($role && (int)$user->role_id === (int)$role->id) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if the current user (or provided user) has at least one of the given permission names.
     * Uses Role -> Permissions relationship (by permission.name) and does not depend on role slugs.
     */
    public static function userHasAnyPermission(string|array $permissions, ?User $user = null): bool
    {
        $user = $user ?: Auth::user();
        if (!$user || !$user->role) return false;

        $permNames = array_map(function ($p) {
            return trim(Str::of($p)->lower());
        }, (array)$permissions);

        return $user->role->permissions()
            ->whereIn(DB::raw('LOWER(name)'), $permNames)
            ->exists();
    }

    /**
     * Check if the user has all the given permissions (by name).
     */
    public static function userHasAllPermissions(array $permissions, ?User $user = null): bool
    {
        $user = $user ?: Auth::user();
        if (!$user || !$user->role) return false;

        $permNames = array_map(function ($p) {
            return trim(Str::of($p)->lower());
        }, $permissions);

        $count = $user->role->permissions()
            ->whereIn(DB::raw('LOWER(name)'), $permNames)
            ->count();

        return $count === count(array_unique($permNames));
    }

    /**
     * Convenience: alias for userHasAnyPermission with a singular, fluent name.
     */
    public static function can(string|array $permissions, ?User $user = null): bool
    {
        return self::userHasAnyPermission($permissions, $user);
    }

    /**
     * ============================================
     * MÉTODOS PARA CONFIGURACIONES DE PDF
     * ============================================
     */

    /**
     * Obtener la dirección configurada para PDFs
     */
    public static function getPdfDireccion(?string $default = ''): string
    {
        return self::getString('pdf.direccion', $default);
    }

    /**
     * Obtener el teléfono configurado para PDFs
     */
    public static function getPdfTelefono(?string $default = ''): string
    {
        return self::getString('pdf.telefono', $default);
    }

    /**
     * Obtener el email configurado para PDFs
     */
    public static function getPdfEmail(?string $default = ''): string
    {
        return self::getString('pdf.email', $default);
    }

    /**
     * Obtener el texto del pie de página para PDFs
     */
    public static function getPdfPiePagina(?string $default = ''): string
    {
        return self::getString('pdf.pie_pagina', $default);
    }

    /**
     * Obtener el nombre del archivo del cintillo (header)
     */
    public static function getPdfCintilloFilename(?string $default = null): ?string
    {
        $filename = self::getString('pdf.cintillo', $default);
        return $filename ?: null;
    }

    /**
     * Obtener la ruta absoluta del archivo del cintillo para usar en PDFs
     * Retorna null si no existe el archivo
     */
    public static function getPdfCintilloPath(?string $default = null): ?string
    {
        $filename = self::getPdfCintilloFilename($default);
        if (!$filename) return null;

        $path = storage_path('app/public/uploads/settings/' . $filename);
        return file_exists($path) ? $path : null;
    }

    /**
     * Obtener la URL pública del cintillo
     */
    public static function getPdfCintilloUrl(?string $default = null): ?string
    {
        $filename = self::getPdfCintilloFilename($default);
        if (!$filename) return null;

        $path = 'uploads/settings/' . $filename;
        return Storage::disk('public')->exists($path) ? asset('storage/' . $path) : null;
    }

    /**
     * Obtener el nombre del archivo del logo
     */
    public static function getPdfLogoFilename(?string $default = null): ?string
    {
        $filename = self::getString('pdf.logo', $default);
        return $filename ?: null;
    }

    /**
     * Obtener la ruta absoluta del archivo del logo para usar en PDFs
     */
    public static function getPdfLogoPath(?string $default = null): ?string
    {
        $filename = self::getPdfLogoFilename($default);
        if (!$filename) return null;

        $path = storage_path('app/public/uploads/settings/' . $filename);
        return file_exists($path) ? $path : null;
    }

    /**
     * Obtener la URL pública del logo
     */
    public static function getPdfLogoUrl(?string $default = null): ?string
    {
        $filename = self::getPdfLogoFilename($default);
        if (!$filename) return null;

        $path = 'uploads/settings/' . $filename;
        return Storage::disk('public')->exists($path) ? asset('storage/' . $path) : null;
    }

    /**
     * Obtener el nombre del archivo de la firma
     */
    public static function getPdfFirmaFilename(?string $default = null): ?string
    {
        $filename = self::getString('pdf.firma', $default);
        return $filename ?: null;
    }

    /**
     * Obtener la ruta absoluta del archivo de la firma para usar en PDFs
     */
    public static function getPdfFirmaPath(?string $default = null): ?string
    {
        $filename = self::getPdfFirmaFilename($default);
        if (!$filename) return null;

        $path = storage_path('app/public/uploads/settings/' . $filename);
        return file_exists($path) ? $path : null;
    }

    /**
     * Obtener la URL pública de la firma
     */
    public static function getPdfFirmaUrl(?string $default = null): ?string
    {
        $filename = self::getPdfFirmaFilename($default);
        if (!$filename) return null;

        $path = 'uploads/settings/' . $filename;
        return Storage::disk('public')->exists($path) ? asset('storage/' . $path) : null;
    }

    /**
     * Obtener todas las configuraciones de PDF en un array asociativo
     * Útil para pasar a las vistas de PDF
     */
    public static function getPdfConfigs(): array
    {
        return [
            'direccion' => self::getPdfDireccion(),
            'telefono' => self::getPdfTelefono(),
            'email' => self::getPdfEmail(),
            'pie_pagina' => self::getPdfPiePagina(),
            'cintillo_path' => self::getPdfCintilloPath(),
            'cintillo_url' => self::getPdfCintilloUrl(),
            'logo_path' => self::getPdfLogoPath(),
            'logo_url' => self::getPdfLogoUrl(),
            'firma_path' => self::getPdfFirmaPath(),
            'firma_url' => self::getPdfFirmaUrl(),
        ];
    }
   
}
