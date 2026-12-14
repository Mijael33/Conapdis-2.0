<?php

use App\Helpers\Utilities;

if (!function_exists('setting')) {
    /**
     * Helper global para leer ajustes desde DB con caché y defaults.
     */
    function setting(string $key, $default = null) {
        return Utilities::get($key, $default);
    }
}

if (!function_exists('setting_bool')) {
    function setting_bool(string $key, ?bool $default = null): ?bool
    {
        return Utilities::getBool($key, $default);
    }
}

if (!function_exists('setting_int')) {
    function setting_int(string $key, ?int $default = null): ?int
    {
        return Utilities::getInt($key, $default);
    }
}
