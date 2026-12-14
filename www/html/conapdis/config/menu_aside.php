<?php
// Aside menu
return [

    'items' => [
        // Dashboard
        [
            'title' => 'Dashboard',
            'root' => true,
            'icon' => 'fas fa-home text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => '/',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Gestión de Usuarios',
            'icon' => 'fas fa-users-cog text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
            'submenu' => [
                [
                    'title' => 'Permisos ',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/permissions',
                    'new-tab' => false,
                    'role' => ['trabajo_social','registro','super_admin']
                ],
                [
                    'title' => 'Roles ',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/roles',
                    'new-tab' => false,
                    'role' => ['super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje']
                ],
                [
                    'title' => 'Usuarios ',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/users',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Audit Logs ',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/audit-logs',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
 
            ]
        ],
        [
            'title' => 'Configuración',
            'icon' => 'fas fa-cogs text-primary',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'],
            'submenu' => [
                [
                    'title' => 'Cargos ',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/positions',
                    'new-tab' => false,
                    'role' => ['trabajo_social','registro','super_admin']
                ],
                [
                    'title' => 'Tipo de Usuarios',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/user-types',
                    'new-tab' => false,
                    'role' => ['super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje']
                ],
                [
                    'title' => 'Actividad Económica',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/economic-activies',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Sectores Económicos',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/economic-sectors',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Tipo de Compañia',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/company-type',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Expediente',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/expedients',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
            ]
        ],
        [
            'title' => 'Ubicación',
            'icon' => 'fas fa-map-marked-alt text-primary',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
            'submenu' => [
                [
                    'title' => 'Paises',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/countries',
                    'new-tab' => false,
                    'role' => ['trabajo_social','registro','super_admin']
                ],
                [
                    'title' => 'Estados',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/states',
                    'new-tab' => false,
                    'role' => ['super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje']
                ],
                [
                    'title' => 'Municipios',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/municipalities',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Parroquias',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/parishes',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ]
            ]
        ],
        [
            'title' => 'Unidad de Inspección',
            'root' => true,
            'icon' => 'flaticon-light text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/inspeccion-units',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Solicitudes de Inspección',
            'root' => true,
            'icon' => 'flaticon-notepad text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/inspection-requests',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Documentos Requeridos',
            'root' => true,
            'icon' => 'fas fa-file-medical text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/document-requirements',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Empresas',
            'root' => true,
            'icon' => 'flaticon-business text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/busines',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Documentos de Empresas',
            'root' => true,
            'icon' => 'flaticon-home-1 text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/document-bussines',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Guía de Inspección',
            'root' => true,
            'icon' => 'flaticon-edit-1 text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/building-inspection',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Boleta de Ordenamiento',
            'root' => true,
            'icon' => 'flaticon-clipboard text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/ordering-ballots',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Acta de Cumplimiento',
            'root' => true,
            'icon' => 'flaticon-interface-10 text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/act-of-compliances',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Certificados ABI',
            'root' => true,
            'icon' => 'fas fa-certificate text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/certificate-abis',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
        ],
        [
            'title' => 'Administrador de Tareas',
            'icon' => 'flaticon-map-location text-primary',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
            'submenu' => [
                [
                    'title' => 'Estatus',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/task-statuses',
                    'new-tab' => false,
                    'role' => ['trabajo_social','registro','super_admin']
                ],
                [
                    'title' => 'Etiquetas de Tareas',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/task-tags',
                    'new-tab' => false,
                    'role' => ['super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje']
                ],
                [
                    'title' => 'Planificar Tarea',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/tasks',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Calendario de Tareas',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/tasks-calendars',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ]
            ]
        ],
        [
            'title' => 'Perfil',
            'root' => true,
            'icon' => 'fas fa-user-lock text-primary', // or can be 'flaticon-home' or any flaticon-*
            'page' => 'admin/password',
            'new-tab' => false,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje'],
        ],
        
        [
            'title' => 'Familia',
            'icon' => 'socicon-myspace text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'],
            'submenu' => [
                [
                    'title' => 'Solicitantes',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/gestion/familia/attendances',
                    'new-tab' => false,
                    'role' => ['trabajo_social','registro','super_admin']
                ],
                [
                    'title' => 'Atenciones',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary',
                    'page' => 'admin/gestion/familia/attentions',
                    'new-tab' => false,
                    'role' => ['super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje']
                ],
                [
                    'title' => 'Listado de ONG',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/list-ong',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
            ]
        ],
        [
            'title' => 'Formación',
            'icon' => 'flaticon-presentation-1 text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin', 'registro','administracion'],
            'submenu' => [
                [
                    'title' => 'Talleres',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/workshop',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],

                [
                    'title' => 'Solicitudes de Formación',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/trainingrequest',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro', 'administracion']
                ],
                [
                    'title' => 'Reportes',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/trainingrequest/reports',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Requerimientos',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/trainingrequirements',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Parentezcos',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/relationships',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ]
            ]
        ],
        [
            'title' => 'Senacoa',
            'icon' => 'flaticon-businesswoman text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin', 'registro'],
            'submenu' => [
                [
                    'title' => 'Listado de Interpretes',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/senacoa',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Reportes',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/senacoa/report',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ]
            ]
        ],
        /*  [
            'title' => 'Configuración del Sistema',
            'icon' => 'fas fa-cog ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['registro'],
            'submenu' => [

                [
                    'title' => 'Paises',
                    'root' => true,
                    'icon' => 'fa fa-asterisk icon_aside',
                    
                    'page' => '/admin/countries',
                    'new-tab' => false,
                    'role' => ['registro']
                ],
                [
                    'title' => 'Estados',
                    'icon' => 'fas fa-cog',
                    'page' => '/admin/states',
                    'root' => true,
                    'new-tab' => false,
                    'role' => ['registro']
                ],
                [
                    'title' => 'Municipios',
                    'icon' => 'fas fa-cog ',
                    'page' => '/admin/parishes',
                    'root' => true,
                    'new-tab' => false,
                    'role' => ['registro']
                ],
                [
                    'title' => 'Acta de Cumplimiento',
                    'icon' => 'fas fa-cog ',
                    'page' => '/admin/act-of-compliances',
                    'root' => true,
                    'new-tab' => false,
                    'role' => ['registro']
                ],
                [
                    'title' => 'Discapacidad General',
                    'icon' => 'fas fa-cog ',
                    'page' => '/admin/disability_general',
                    'root' => true,
                    'new-tab' => false,
                    'role' => ['registro']
                ],
            ]
        ], */
        /* [
            'title' => 'Familia',
            'icon' => 'flaticon-users text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin'],
            'submenu' => [

                [
                    'title' => 'Solicitantes',
                    'root' => true,
                    'icon' => 'flaticon-users text-primary', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/familia/attendances',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro', 'trabajo_social']
                ]
            ]
        ], */
        /* [
            'title' => 'Familia',
            'icon' => 'flaticon-users text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'],
            'submenu' => [

                [
                    'title' => 'Solicitantes',
                    'root' => true,
                    'icon' => 'flaticon-users text-warning',
                    'page' => 'admin/gestion/familia/attendances',
                    'new-tab' => false,
                    'role' => [ 'trabajo_social']
                ],
                [
                    'title' => 'Atenciones',
                    'root' => true,
                    'icon' => 'flaticon-users text-warning',
                    'page' => 'admin/gestion/familia/attentions',
                    'new-tab' => false,
                    'role' => ['psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje']
                ]
            ]
        ],
        [
            'title' => 'Formación',
            'icon' => 'flaticon-presentation-1 text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin'],
            'submenu' => [
                [
                    'title' => 'Talleres',
                    'root' => true,
                    'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/workshop',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],

                [
                    'title' => 'Solicitudes de Formación',
                    'root' => true,
                    'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/trainingrequest',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],
                [
                    'title' => 'Reportes',
                    'root' => true,
                    'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/trainingrequest/reports',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ]
            ]
        ],
        [
            'title' => 'Senacoa',
            'icon' => 'flaticon-businesswoman text-primary ',
            'bullet' => 'line',
            'root' => true,
            'role' => ['super_admin'],
            'submenu' => [
                [
                    'title' => 'Listado de Interpretes',
                    'root' => true,
                    'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/senacoa',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ],

                [
                    'title' => 'Reportes',
                    'root' => true,
                    'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'page' => 'admin/gestion/formacion/trainingrequest',
                    'new-tab' => false,
                    'role' => ['super_admin', 'registro']
                ]
            ]
        ],*/



    ] 

];
