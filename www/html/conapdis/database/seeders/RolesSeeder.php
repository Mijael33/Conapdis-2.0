<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            'trabajo_social'            => 'Trabajo Social',
            'psicopedagogia'            => 'Psicopedagogía',
            'docente_regular'           => 'Docente Regular',
            'terapista_de_lenguaje'     => 'Terapista de Lenguaje',
            'terapista_ocupacional'     => 'Terapista Ocupacional',
            'psicologia'                => 'Psicología',
            'medico'                    => 'Médico',
            'terapia_de_lenguaje'       => 'Terapia de Lenguaje',
        ];

        foreach ($roles as $slug => $title) {
            Role::create([
                'title' => $title,
                'name' => $slug,
                'slug' => $slug,
            ]);
        }
    }
}
