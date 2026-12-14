<?php

return [
    // Excluir modelos/clases del log global
    'exclude_models' => [
        App\Models\AuditLog::class,
    ],

    // Excluir tablas (por si algunos modelos antiguos no usan Eloquent conventional)
    'exclude_tables' => [
        'audit_logs', 'migrations', 'password_resets', 'failed_jobs', 'jobs', 'job_batches', 'sessions',
    ],

    // Excluir atributos sensibles (no guardar valores)
    'exclude_attributes' => [
        'password', 'password_hash', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes', 'token', 'secret',
    ],

    // Excluir cambios de timestamps para updates
    'exclude_timestamps' => true,

    // Omitir logs cuando corre en consola (artisan). Útil si solo queremos auditoría web.
    'skip_console' => false,
];
