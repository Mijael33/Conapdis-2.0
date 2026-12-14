<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categorias = [
            [
                'nombre' => 'Error del sistema',
                'slug' => 'error-del-sistema',
                'descripcion' => 'Algo que debería funcionar y no funciona (bug).',
                'es_error' => true,
                'prioridad_por_defecto' => 1,
            ],
            [
                'nombre' => 'Duda / Cómo se hace',
                'slug' => 'duda',
                'descripcion' => 'El sistema funciona, pero el usuario no está seguro de cómo usarlo.',
                'es_error' => false,
                'prioridad_por_defecto' => 4,
            ],
            [
                'nombre' => 'Requerimiento / Mejora',
                'slug' => 'requerimiento',
                'descripcion' => 'Solicitud de nueva funcionalidad o mejora.',
                'es_error' => false,
                'prioridad_por_defecto' => 5,
            ],
        ];

        foreach ($categorias as $cat) {
            DB::table('incidencia_categorias')->updateOrInsert(
                ['slug' => $cat['slug']],
                array_merge($cat, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $estatuses = [
            ['nombre' => 'Abierta', 'slug' => 'abierta', 'es_final' => false],
            ['nombre' => 'En revisión', 'slug' => 'en-revision', 'es_final' => false],
            ['nombre' => 'En progreso', 'slug' => 'en-progreso', 'es_final' => false],
            ['nombre' => 'Resuelta', 'slug' => 'resuelta', 'es_final' => true],
            ['nombre' => 'Cerrada', 'slug' => 'cerrada', 'es_final' => true],
        ];

        foreach ($estatuses as $st) {
            DB::table('incidencia_estatus')->updateOrInsert(
                ['slug' => $st['slug']],
                array_merge($st, ['created_at' => $now, 'updated_at' => $now])
            );
        }
    }
}
