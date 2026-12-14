<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Incidencias - Notificaciones
    |--------------------------------------------------------------------------
    |
    | Correos que recibirán notificación automática cuando la incidencia sea
    | de tipo "Error" (prioridad 1).
    |
    */
    'error_emails' => array_values(array_filter(array_map('trim', explode(',', env('INCIDENCIAS_ERROR_EMAILS', ''))))),

    // Tamaño máximo de la imagen (KB). 10MB por defecto para screenshots/fotos.
    'max_image_kb' => (int) env('INCIDENCIAS_MAX_IMAGE_KB', 10240),
];
