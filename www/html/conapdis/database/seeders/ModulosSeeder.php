<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Role;
use App\Models\roles;
use App\Models\Modulo;
use App\Models\MenuItem;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use App\Models\LevelInstruction;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ModulosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $modulos = [
            'registro' => 'Registro',
            'fiscalizacion' => 'Fiscalizacion',
            'familia' => 'Gestion',
            'senacoa' => 'Gestion',
            'ong'  => 'Gestion',
            'interprete' =>  'Gestion',
            'proveedores' =>  'Gestion',
            'gestion'  =>   'Gestion',
            'gerencia' =>   'gerencia'

        ];

        foreach ($modulos as $name=>$gerencia) {
            Modulo::create([
                'name' => $name,
                'gerencia' => $gerencia,
                'slug' =>  Str::of(trim(strtolower($name)))->slug("_")->__toString()
            ]);
        }

        /* ROLES  */

        /* $roles = [
            'Gerencia Gestion'  => 8,
            'Gerencia Registro' => 1,
            'Coordinador Familia' => 3,
            'Coordinador Senacoa' => 4,
            'Coordinador Formación' => 10,
            'Coordinador ONG' => 5,
            'Coordinador Proveedores' => 7,
            'Coordinador Interprete' =>6,
        ];

        foreach ($roles as $title=>$moduloId) {
            $slug = Str::of(trim(strtolower($title)))->slug("_")->__toString();

            Role::create([
                'title'         => $title,
                'name'          => $slug,
                'guard_name'    => $slug,
                'slug'          =>  $slug,
                'modulo_id'     => $moduloId,
            ]);
        } 

        $mainMenu = Menu::create([
            'name' => 'Menú Principal',
        ]);

        $items = [
                // Dashboard
                [
                    'title' => 'Dashboard',
                    'root' => true,
                    'icon' => 'flaticon-home-1 text-warning',
                    'route' => '/',
                    'order' => 1,
                    'permissions' => '',
                    'new-tab' => false,
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje',
                    'children' => [],
                ],
                [
                    'title' => 'Gestión de Usuarios',
                    'icon' => 'fas fa-users-cog text-warning ',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 2,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                    'children' => [
                        [
                            'title' => 'Permisos ',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/permissions',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'trabajo_social','registro','super_admin'
                        ],
                        [
                            'title' => 'Roles ',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/roles',
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' => 'super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'
                        ],
                        [
                            'title' => 'Usuarios ',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/users',
                            'new-tab' => false,
                            'order' => 3,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Audit Logs ',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/audit-logs',
                            'new-tab' => false,
                            'order' => 4,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
        
                    ]
                ],
                [
                    'title' => 'Configuración',
                    'icon' => 'fas fa-cogs text-warning',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 3,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje',
                    'children' => [
                        [
                            'title' => 'Cargos ',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/positions',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'trabajo_social','registro','super_admin'
                        ],
                        [
                            'title' => 'Tipo de Usuarios',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/user-types',
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' => 'super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'
                        ],
                        [
                            'title' => 'Actividad Económica',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/economic-activies',
                            'new-tab' => false,
                            'order' => 3,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Sectores Económicos',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/economic-sectors',
                            'new-tab' => false,
                            'order' => 4,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Tipo de Compañia',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/company-type',
                            'new-tab' => false,
                            'order' => 5,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Expediente',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/expedients',
                            'new-tab' => false,
                            'order' => 6,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                    ]
                ],
                [
                    'title' => 'Ubicación',
                    'icon' => 'flaticon-map-location text-warning',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 4,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                    'children' => [
                        [
                            'title' => 'Paises',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/countries',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'trabajo_social','registro','super_admin'
                        ],
                        [
                            'title' => 'Estados',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/states',
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' => 'super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'
                        ],
                        [
                            'title' => 'Municipios',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/municipalities',
                            'new-tab' => false,
                            'order' => 3,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Parroquias',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/parishes',
                            'new-tab' => false,
                            'order' => 4,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ]
                    ]
                ],
                [
                    'title' => 'Unidad de Inspección',
                    'root' => true,
                    'icon' => 'flaticon-light text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/inspeccion-units',
                    'new-tab' => false,
                    'order' => 5,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Solicitudes de Inspección',
                    'root' => true,
                    'icon' => 'flaticon-notepad text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/inspection-requests',
                    'new-tab' => false,
                    'order' => 6,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Documentos Requeridos',
                    'root' => true,
                    'icon' => 'flaticon-folder-4 text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/document-requirements',
                    'new-tab' => false,
                    'order' => 7,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Empresas',
                    'root' => true,
                    'icon' => 'flaticon-business text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/busines',
                    'new-tab' => false,
                    'order' => 8,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Documentos de Empresas',
                    'root' => true,
                    'icon' => 'flaticon-home-1 text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/document-bussines',
                    'new-tab' => false,
                    'order' => 9,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Guía de Inspección',
                    'root' => true,
                    'icon' => 'flaticon-edit-1 text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/building-inspection',
                    'new-tab' => false,
                    'order' => 10,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Boleta de Ordenamiento',
                    'root' => true,
                    'icon' => 'flaticon-clipboard text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/ordering-ballots',
                    'new-tab' => false,
                    'order' => 11,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Acta de Cumplimiento',
                    'root' => true,
                    'icon' => 'flaticon-interface-10 text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/act-of-compliances',
                    'new-tab' => false,
                    'order' => 12,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Certificados ABI',
                    'root' => true,
                    'icon' => 'fas fa-certificate text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/certificate-abis',
                    'new-tab' => false,
                    'order' => 13,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Administrador de Tareas',
                    'icon' => 'flaticon-map-location text-warning',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 14,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                    'children' => [
                        [
                            'title' => 'Estatus',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/task-statuses',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'trabajo_social','registro','super_admin'
                        ],
                        [
                            'title' => 'Etiquetas de Tareas',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/task-tags',
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' => 'super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional',  'medico', 'terapia_de_lenguaje'
                        ],
                        [
                            'title' => 'Planificar Tarea',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/tasks',
                            'new-tab' => false,
                            'order' => 3,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Calendario de Tareas',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/tasks-calendars',
                            'new-tab' => false,
                            'order' => 4,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ]
                    ]
                ],
                [
                    'title' => 'Perfil',
                    'root' => true,
                    'icon' => 'fas fa-user-lock text-warning', // or can be 'flaticon-home' or any flaticon-*
                    'route' => 'admin/password',
                    'new-tab' => false,
                    'order' => 15,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'medico', 'terapia_de_lenguaje',
                ],
                [
                    'title' => 'Familia',
                    'icon' => 'socicon-myspace text-warning ',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 16,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje',
                    'children' => [
                        [
                            'title' => 'Solicitantes',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/gestion/familia/attendances',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'trabajo_social','registro','super_admin'
                        ],
                        [
                            'title' => 'Atenciones',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning',
                            'route' => 'admin/gestion/familia/attentions',
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' => 'super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'
                        ],
                        [
                            'title' => 'Listado de ONG',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/list-ong',
                            'new-tab' => false,
                            'order' => 3,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                    ]
                ],
                [
                    'title' => 'Formación',
                    'icon' => 'flaticon-presentation-1 text-warning ',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 17,
                    'permissions' => '',
                    'role' => 'super_admin', 'registro','administracion',
                    'children' => [
                        [
                            'title' => 'Talleres',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/gestion/formacion/workshop',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],

                        [
                            'title' => 'Solicitudes de Formación',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/gestion/formacion/trainingrequest',
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro', 'administracion'
                        ],
                        [
                            'title' => 'Reportes',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/gestion/formacion/trainingrequest/reports',
                            'new-tab' => false,
                            'order' => 3,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Requerimientos',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/gestion/formacion/trainingrequirements',
                            'new-tab' => false,
                            'order' => 4,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Parentezcos',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/relationships',
                            'new-tab' => false,
                            'order' => 5,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ]
                    ]
                ],
                [
                    'title' => 'Senacoa',
                    'icon' => 'flaticon-businesswoman text-warning ',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 18,
                    'permissions' => '',
                    'role' => ['super_admin', 'registro'],
                    'children' => [
                        [
                            'title' => 'Listado de Interpretes',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/senacoa',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ],
                        [
                            'title' => 'Reportes',
                            'root' => true,
                            'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                            'route' => 'admin/senacoa/report',
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' => 'super_admin', 'registro'
                        ]
                    ]
                ],
                 [
                    'title' => 'Configuración del Sistema',
                    'icon' => 'fas fa-cog ',
                    'bullet' => 'line',
                    'root' => true,
                    'order' => 19,
                    'permissions' => '',
                    'role' => 'super_admin','registro',
                    'children' => [

                        [
                            'title' => 'Paises',
                            'root' => true,
                            'icon' => 'fa fa-asterisk icon_aside',
                            'route' => '/admin/countries',
                            'new-tab' => false,
                            'order' => 1,
                            'permissions' => '',
                            'role' => 'super_admin'
                        ],
                        [
                            'title' => 'Estados',
                            'icon' => 'fas fa-cog',
                            'route' => '/admin/states',
                            'root' => true,
                            'new-tab' => false,
                            'order' => 2,
                            'permissions' => '',
                            'role' =>'super_admin'
                        ],
                        [
                            'title' => 'Municipios',
                            'icon' => 'fas fa-cog ',
                            'route' => '/admin/parishes',
                            'root' => true,
                            'new-tab' => false,
                            'order' => 3,
                            'permissions' => '',
                            'role' => 'super_admin'
                        ],
                        [
                            'title' => 'Acta de Cumplimiento',
                            'icon' => 'fas fa-cog ',
                            'route' => '/admin/act-of-compliances',
                            'root' => true,
                            'new-tab' => false,
                            'order' => 4,
                            'permissions' => '',
                            'role' => 'super_admin'
                        ],
                        [
                            'title' => 'Discapacidad General',
                            'icon' => 'fas fa-cog ',
                            'route' => '/admin/disability_general',
                            'root' => true,
                            'new-tab' => false,
                            'order' => 5,
                            'permissions' => '',
                            'role' => 'super_admin','registro'
                        ],
                    ]
                ],
                            
        ];

        // Recorrer y guardar en la base de datos
        foreach ($items as $index => $item) {
            $this->createMenuItem($mainMenu->id, $item, null);
        }

    }

    private function createMenuItem($menuId, $item, $parentId = null)
    {
        $menuItem = MenuItem::create([
            'menu_id' => $menuId,
            'parent_id' => $parentId,
            'title' => $item['title'],
            'url' => $item['route'] ?? null,
            'icon' => $item['icon'] ?? null,
            'order' => $item['order'] ?? 0,
            'permissions' => $item['permissions'] ?? null,
            'roles' => $item['roles'] ?? null,
        ]);

        if (!empty($item['children'])) {
            foreach ($item['children'] as $child) {
                $this->createMenuItem($menuId, $child, $menuItem->id);
            }
        }
    } */
        
}
