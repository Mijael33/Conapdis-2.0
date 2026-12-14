<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Setting extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $guarded = ['id'];

    protected static function booted()
    {
        // Antes de guardar: si la clave es sensible y el valor viene vacío, mantener el existente;
        // si viene en claro, cifrarlo automáticamente con prefijo {ENC}
        static::saving(function (Setting $setting) {
            $key = (string) ($setting->setting_key ?? '');
            $val = $setting->setting_value;

            if ($key === '') return;

            if (self::isSensitiveKey($key)) {
                // Si viene vacío, conservar valor anterior (no sobreescribir secretos por accidente)
                if ($val === null || $val === '') {
                    $original = $setting->getOriginal('setting_value');
                    if ($original !== null) {
                        $setting->setting_value = $original;
                        return;
                    }
                }

                // Si ya está cifrado, no tocar
                if (is_string($val) && str_starts_with($val, '{ENC}')) {
                    return;
                }

                // Cifrar si hay contenido
                $string = is_null($val) ? '' : (string) $val;
                if ($string !== '') {
                    try {
                        $setting->setting_value = '{ENC}' . Crypt::encryptString($string);
                    } catch (\Throwable $e) {
                        Log::error("No se pudo cifrar setting '{$key}' en saving: " . $e->getMessage());
                    }
                }
            }
        });

        // Limpiar caché asociada a la clave cuando cambie/elimine
        static::saved(function (Setting $setting) {
            if (!empty($setting->setting_key)) {
                Cache::forget('settings:' . $setting->setting_key);
            }
        });

        static::deleted(function (Setting $setting) {
            if (!empty($setting->setting_key)) {
                Cache::forget('settings:' . $setting->setting_key);
            }
        });

        static::restored(function (Setting $setting) {
            if (!empty($setting->setting_key)) {
                Cache::forget('settings:' . $setting->setting_key);
            }
        });
    }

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

}