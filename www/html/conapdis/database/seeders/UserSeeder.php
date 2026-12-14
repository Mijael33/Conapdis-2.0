<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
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
            $role = Role::where('slug', $slug)->first();

            if (!$role) {
                continue;
            }

            for ($i = 1; $i <= 3; $i++) {
                $user = new User;
                $user->username = "{$title}_user{$i}";
                $user->username_canonical = "{$title}_user{$i}";
                $user->first_name = "{$title}";
                $user->last_name = "{$slug}_user{$i}";
                $user->email = "{$slug}_user{$i}@example.com";
                $user->email_canonical = "{$slug}_user{$i}@example.com";
                $user->password = bcrypt('123456');
                $user->role_id = $role->id;
                $user->enabled  = 1;
                $user->save();
            }
        }
    }
}
