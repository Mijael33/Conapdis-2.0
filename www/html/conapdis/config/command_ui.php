<?php

return [
    // Lista de comandos que se expondrán en la interfaz
    // Agrega aquí los tuyos de forma segura
    'commands' => [
        [
            'key' => 'pcd_provision',
            'label' => 'Provisionar usuarios PCD',
            'signature' => 'pcd:provision-users',
            'default_options' => [
                '--send-emails' => '1',
                '--auto-batch' => '1',
                '--batch-size' => '50',
                '--sleep-ms' => '1200',
                '--batch-sleep-ms' => '5000',
                '--max-emails' => '400',
                '--resume-key' => 'pcd_provision_cursor',
            ],
            'help' => 'Crea usuarios para PCD certificadas y envía credenciales (si hay correo).',
            'flags' => [
                [
                    'name' => '--send-emails',
                    'type' => '0 | 1',
                    'default' => '1',
                    'description' => 'Si vale 1, intenta enviar por email las credenciales al crear el usuario (solo si la persona tiene correo). Si vale 0, no envía correos.',
                    'example' => '--send-emails=1',
                ],
                [
                    'name' => '--only-missing',
                    'type' => '0 | 1',
                    'default' => '1',
                    'description' => 'Si vale 1, solo crea usuarios que no existen; si ya existe, lo salta. Si vale 0, también puede re-vincular/asegurar enlaces sin recrear.',
                    'example' => '--only-missing=1',
                ],
                [
                    'name' => '--sleep-ms',
                    'type' => 'entero (milisegundos)',
                    'default' => '0',
                    'description' => 'Latencia entre envíos de correo para evitar bloqueos del proveedor SMTP (ej. Gmail). Recomendado 800-1500ms.',
                    'example' => '--sleep-ms=1200',
                ],
                [
                    'name' => '--limit',
                    'type' => 'entero',
                    'default' => '0',
                    'description' => 'Procesa solo N registros en esta ejecución (para enviar por partes). 0 = sin límite.',
                    'example' => '--limit=50',
                ],
                [
                    'name' => '--auto-batch',
                    'type' => '0 | 1',
                    'default' => '0',
                    'description' => 'Si vale 1, el comando itera automáticamente en lotes hasta terminar (o hasta alcanzar topes de límite y/o max-emails).',
                    'example' => '--auto-batch=1',
                ],
                [
                    'name' => '--batch-size',
                    'type' => 'entero',
                    'default' => '50',
                    'description' => 'Cantidad de registros por lote interno al auto-batch.',
                    'example' => '--batch-size=50',
                ],
                [
                    'name' => '--batch-sleep-ms',
                    'type' => 'entero (milisegundos)',
                    'default' => '0',
                    'description' => 'Latencia entre lotes (además de la latencia entre correos).',
                    'example' => '--batch-sleep-ms=5000',
                ],
                [
                    'name' => '--max-emails',
                    'type' => 'entero',
                    'default' => '0',
                    'description' => 'Tope de correos a enviar en esta ejecución. 0 = sin tope.',
                    'example' => '--max-emails=400',
                ],
                [
                    'name' => '--resume-key',
                    'type' => 'texto',
                    'default' => '',
                    'description' => 'Clave para reanudar: guarda y lee el último persona_id procesado (en caché). Útil con cron diario.',
                    'example' => '--resume-key=pcd_provision_cursor',
                ],
            ],
        ],
        [
            'key' => 'check_periods',
            'label' => 'Verificar períodos',
            'signature' => 'periods:check',
            'default_options' => [
            ],
            'help' => 'Ejecuta la verificación de períodos programada (equivalente al cron).',
            'flags' => [
                // Este comando no requiere flags actualmente
            ],
        ],
        [
            'key' => 'check_model_relations',
            'label' => 'Revisar relaciones de modelos',
            'signature' => 'models:check-relations',
            'default_options' => [
            ],
            'help' => 'Escanea modelos y valida relaciones básicas (existencia de tablas/contajes).',
            'flags' => [
                // Sin flags por ahora
            ],
        ],
    ],
];
