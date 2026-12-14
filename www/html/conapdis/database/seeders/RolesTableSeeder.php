<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            [
                'id'    => 1,
                'title' => 'Super Admin',
                'slug'  => 'super_admin' 
            ],
            [
                'id'    => 2,
                'title' => 'Presidenta',
                'slug'  => 'presidenta',
            ],
            [
                'id'    => 3,
                'title' => 'Director',
                'slug'  => 'director',
            ],
            [
                'id'    => 4,
                'title' => 'Gerente',
                'slug'  => 'gerente',
            ],
            [
                'id'    => 5,
                'title' => 'Coordinador Nacional de Fiscalización',
                'slug'  => 'coord_nac_fiscalizacion'
            ],
            [
                'id'    => 6,
                'title' => 'Coord Nacional de Seguimiento y Control',
                'slug'  => 'coord_nac_seg_control'
            ],
            [
                'id'    => 7,
                'title' => 'Unidad de Fiscalización Estadal',
                'slug'  => 'ufe'
            ],
            [
                'id'    => 8,
                'title' => 'Unidad de Fiscalización Municipal',
                'slug'  => 'ufm'
            ],
            [
                'id'    => 9,
                'title' => 'Inspector',
                'slug'  => 'inspector'
            ],
            
        ];

        Role::insert($roles);
    }
}
