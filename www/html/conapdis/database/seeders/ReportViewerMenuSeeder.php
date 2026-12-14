<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Menu;

class ReportViewerMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Verificar si ya existe el elemento de menú
        $existingItem = MenuItem::where('url', 'reportes')->first();
        
        if (!$existingItem) {
            // Buscar el último orden para colocarlo al final
            $lastOrder = MenuItem::max('order') ?: 0;
            
            // Crear el elemento de menú para el visor de reportes
            MenuItem::create([
                'menu_id' => 1, // Asumiendo que el menú principal tiene ID 1
                'parent_id' => null, // Es un elemento de primer nivel
                'title' => 'Centro de Reportes',
                'url' => 'reportes',
                'icon' => 'fas fa-chart-bar', // Ícono de gráficas/reportes
                'permissions' => null, // Sin permisos específicos por ahora
                'roles' => 'admin,user,gerente,coordinador', // Roles que pueden acceder
                'order' => $lastOrder + 1,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->command->info('✅ Elemento de menú "Centro de Reportes" creado exitosamente.');
        } else {
            $this->command->warn('⚠️  El elemento de menú "Centro de Reportes" ya existe.');
        }

        // Opcional: Crear submenús si es necesario
        $reportMenu = MenuItem::where('url', 'reportes')->first();
        
        if ($reportMenu) {
            // Verificar si ya existe el submenú de administración de reportes
            $adminReportMenu = MenuItem::where('url', 'admin/reportes')->first();
            
            if (!$adminReportMenu) {
                MenuItem::create([
                    'menu_id' => 1,
                    'parent_id' => $reportMenu->id, // Es hijo del Centro de Reportes
                    'title' => 'Gestionar Reportes',
                    'url' => 'admin/reportes',
                    'icon' => 'fas fa-cogs',
                    'permissions' => 'admin_reportes', // Solo administradores
                    'roles' => 'admin,gerente',
                    'order' => 1,
                    'active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $this->command->info('✅ Submenú "Gestionar Reportes" creado exitosamente.');
            }
        }
    }
}
