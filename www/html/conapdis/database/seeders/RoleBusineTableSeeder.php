<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleBusineTableSeeder extends Seeder
{
    public function run()
    {
        $role = [
            [
                'id'    => 10,
                'title' => 'User Empresa',
                'slug'  => 'user_empresa' 
            ],
        ];

        Role::insert($role);
    }
}
