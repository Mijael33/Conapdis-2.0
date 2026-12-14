<?php

namespace Database\Seeders;

use App\Models\roles;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use App\Models\LevelInstruction;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /* $roless = [
                    'bac',
                    'tm',                   
                    'lic',
                    'ing',
                    'mag',
                    'doc'
        ];

        foreach ($roless as $name) {
            LevelInstruction::create([
                'name' => $name,
            ]);
        } */

       $items = [
            // Dashboard
            [
                'title' => 'Dashboard',
                'root' => true,
                'icon' => 'flaticon-home-1 text-primary', 
                'page' => '/',
                'new-tab' => false,
                'roles' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'],
            ],
        
            [
                'title' => 'Familia',
                'icon' => 'flaticon-users text-primary ',
                'page' => null,
                'bullet' => 'line',
                'root' => true,
                'roles' => ['super_admin', 'registro', 'trabajo_social', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'trabajo_social', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje'],
                'submenu' => [
                    [
                        'title' => 'Solicitantes',
                        'root' => true,
                        'icon' => 'flaticon-users text-warning',
                        'page' => 'admin/gestion/familia/attendances',
                        'new-tab' => false,
                        'roles' => ['trabajo_social','registro','super_admin']
                    ],
                    [
                        'title' => 'Atenciones',
                        'root' => true,
                        'icon' => 'flaticon-users text-warning',
                        'page' => 'admin/gestion/familia/attentions',
                        'new-tab' => false,
                        'roles' => ['super_admin', 'psicopedagogia', 'docente_regular', 'terapista_de_lenguaje', 'terapista_ocupacional', 'psicologia', 'medico', 'terapia_de_lenguaje']
                    ]
                ]
            ],
            [
                'title' => 'Formación',
                'icon' => 'flaticon-presentation-1 text-primary ',
                'page' => null,
                'bullet' => 'line',
                'root' => true,
                'roles' => ['super_admin', 'registro'],
                'submenu' => [
                    [
                        'title' => 'Talleres',
                        'root' => true,
                        'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                        'page' => 'admin/gestion/formacion/workshop',
                        'new-tab' => false,
                        'roles' => ['super_admin', 'registro']
                    ],

                    [
                        'title' => 'Solicitudes de Formación',
                        'root' => true,
                        'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                        'page' => 'admin/gestion/formacion/trainingrequest',
                        'new-tab' => false,
                        'roles' => ['super_admin', 'registro']
                    ],
                    [
                        'title' => 'Reportes',
                        'root' => true,
                        'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                        'page' => 'admin/gestion/formacion/trainingrequest/reports',
                        'new-tab' => false,
                        'roles' => ['super_admin', 'registro']
                    ]
                ]
            ],
            [
                'title' => 'Senacoa',
                'icon' => 'flaticon-businesswoman text-primary ',
                'page' => null,
                'bullet' => 'line',
                'root' => true,
                'roles' => ['super_admin', 'registro'],
                'submenu' => [
                    [
                        'title' => 'Listado de Interpretes',
                        'root' => true,
                        'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                        'page' => 'admin/senacoa',
                        'new-tab' => false,
                        'roles' => ['super_admin', 'registro']
                    ],
                    [
                        'title' => 'Reportes',
                        'root' => true,
                        'icon' => 'flaticon-users text-warning', // or can be 'flaticon-home' or any flaticon-*
                        'page' => 'admin/senacoa/report',
                        'new-tab' => false,
                        'roles' => ['super_admin', 'registro']
                    ]
                ]
            ],
            [
                'title' => 'Configuración del Sistema',
                'icon' => 'fas fa-cog ',
                'page' => null,
                'bullet' => 'line',
                'root' => true,
                'roles' => ['registro'],
                'submenu' => [

                    [
                        'title' => 'Paises',
                        'root' => true,
                        'icon' => 'fa fa-asterisk icon_aside',
                        
                        'page' => '/admin/countries',
                        'new-tab' => false,
                        'roles' => ['registro']
                    ],
                    [
                        'title' => 'Estados',
                        'icon' => 'fas fa-cog',
                        'page' => '/admin/states',
                        'root' => true,
                        'new-tab' => false,
                        'roles' => ['registro']
                    ],
                    [
                        'title' => 'Municipios',
                        'icon' => 'fas fa-cog ',
                        'page' => '/admin/parishes',
                        'root' => true,
                        'new-tab' => false,
                        'roles' => ['registro']
                    ],
                    [
                        'title' => 'Acta de Cumplimiento',
                        'icon' => 'fas fa-cog ',
                        'page' => '/admin/act-of-compliances',
                        'root' => true,
                        'new-tab' => false,
                        'roles' => ['registro']
                    ],
                    [
                        'title' => 'Discapacidad General',
                        'icon' => 'fas fa-cog ',
                        'page' => '/admin/disability_general',
                        'root' => true,
                        'new-tab' => false,
                        'roles' => ['registro']
                    ],
                ]
            ]
        



        ];

        foreach ($items as $item) {
            /* $parentId = null;
            if (isset($item['parent_id'])) {
                $parentId = MenuItem::find($item['parent_id']);
                if ($parentId) {
                    $parentId = $parentId->id;
                }
            } */

           $menuItem = MenuItem::create([
                'title' => $item['title'],
                'page' => $item['page'],
                'roles' => json_encode($item['roles']),
                'parent_id' => null,
                'order' => $item['order'] ?? 0,
                'icon' => $item['icon'],
                'active' => $item['active'] ?? 1,
                'root' => $item['root'] ?? 1,
                'new_tab' => $item['new_tab'] ?? 1,
                'bullet' => $item['bullet'] ?? '1',
            ]);

            if (isset($item['submenu'])) {
                $this->saveMenuItems($item['submenu'], $menuItem->id);
            }
        }
    }

    function saveMenuItems($items, $parentId = null) {
        foreach ($items as $item) {
            MenuItem::create([
                'title' => $item['title'],
                'page' => $item['page'],
                'roles' => json_encode($item['roles']),
                'parent_id' => $parentId,
                'order' => $item['order'] ?? 0,
                'icon' => $item['icon'],
                'active' => $item['active'] ?? 1,
                'root' => $item['root'] ?? 1,
                'new_tab' => $item['new_tab'] ?? 1,
                'bullet' => $item['bullet'] ?? '1',
            ]);

        }
    }
}
