<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\InspeccionUnit;
use App\Models\User;
use App\Models\UserType;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        $userTypes = [
            [
                'id'    => 1,
                'name'  => 'Jurídica (J)',
            ],
            [
                'id'    => 2,
                'name'  => 'PYMES',
            ],
            [
                'id'    => 3,
                'name'  => 'NATURAL (V o E)',
            ],
            [
                'id'    => 4,
                'name'  => 'Gubernamental (G)',
            ],
            [
                'id'    => 5,
                'name'  => 'Comités',
            ],
            [
                'id'    => 6,
                'name'  => 'Fundaciones',
            ],
            [
                'id'    => 7,
                'name'  => 'Movimiento Social',
            ],
            [
                'id'    => 8,
                'name'  => 'ONG',
            ]
        ];

        UserType::insert($userTypes);

        $users = [
            [
                'id'              => 1,
                'email'           => 'superadmin@conapdis.com',
                'password'        => bcrypt('password'),
                'remember_token'  => null,
                'username'        => 'super',
                'first_name'      => 'Super Admin',
                'last_name'       => 'superadmin',
                'phone'           => '04123698521',
                'address'         => 'direccion del empleado',
                'type_rif'        => 'V',
                'rif'             => '16123654',
                'birthdate'       => '1990-05-10',
                'is_active'       => 1,
                'country_id'      => 1,
                'state_id'        => 14,
                'municipality_id' => 240,
                'type_identity_card' => '1',
                'number_document_identity' => 186321478,
                'parishe_id' => 645,
            ],
            [
                'id'             => 2,
                'email'          => 'presidenta@admin.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'presidenta',
                'first_name'     => 'Presidenta',
                'last_name'      => 'Conapdis',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card' => '1',
                'number_document_identity' => 123698574,
                'parishe_id' => 645,
            ],
            [
                'id'             => 3,
                'email'          => 'director@conapdis.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'director_nacional',
                'first_name'     => 'Director',
                'last_name'      => 'Nacional',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card' => '1',
                'number_document_identity' => 14256369,
                'parishe_id' =>  645,
            ],
            [
                'id'             => 4,
                'email'          => 'gerente@conapdis.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'gerente_nacional',
                'first_name'     => 'Gerente',
                'last_name'      => 'Nacional',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card'    => '1',
                'number_document_identity' => 16093800,
                'parishe_id'    => 645,
            ],
            [
                'id'             => 5,
                'email'          => 'coordinador_nac_fiscalizacion@conapdis.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'coord_nac_fiscalizacion',
                'first_name'     => 'Coordinador',
                'last_name'      => 'Nacional Fiscalización',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card' => '1',
                'number_document_identity' => 14857966,
                'parishe_id'    => 645,
            ],
            [
                'id'             => 6,
                'email'          => 'coordinador_nac_seg_control@conapdis.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'coord_nac_seg_control',
                'first_name'     => 'Coordinador Nacional',
                'last_name'      => 'Seguimiento y Control',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card' => '1',
                'number_document_identity' => 11456987,
                'parishe_id' => 645,
                
            ],
            [
                'id'             => 7,
                'email'          => 'ufe@conapdis.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'ufe',
                'first_name'     => 'Unidad de ',
                'last_name'      => 'Fiscalizacion',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card' => '1',
                'number_document_identity' => 15698741,
                'parishe_id' => 645,
            ],
            [
                'id'             => 8,
                'email'          => 'ufm@conapdis.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'ufm',
                'first_name'     => 'Unidad de ',
                'last_name'      => 'Fiscalización Municipal',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card' => '1',
                'number_document_identity' => 13698524,
                'parishe_id' => 645,
            ],
            [
                'id'             => 9,
                'email'          => 'inspector@conapdis.com',
                'password'       => bcrypt('password'),
                'remember_token' => null,
                'username'       => 'inspector',
                'first_name'     => 'inspector',
                'last_name'      => 'conapdis',
                'phone'          => '04123698521',
                'address'        => 'direccion del empleado',
                'type_rif'       => 'V',
                'rif'            => '16123654',
                'birthdate'      => '1990-05-10',
                'is_active'      => 1,
                'country_id'      => 1,
                'state_id'       => 14,
                'municipality_id' => 240,
                'type_identity_card' => '2',
                'number_document_identity' => 17987412,
                'parishe_id' => 645,
            ],
        ];

        User::insert($users);

        $inspeccionUnit = [
            [
                'id'                        => 1,
                'name'                      => 'UFEM',
                'providence_administrative' => 'UFEM-001',
                'providence_date'           => '2000-10-01', 
                'coordinator_name'          => 'jose rondon',
                'type_unit'                 => 'Estadal',
                'country_id'                => 1,
                'state_id'                  => 15,
                'municipality_id'           => 240,


            ],
            [
                'id'                        => 2,
                'name'                      => 'UFEA',
                'providence_administrative' => 'UFEA-002',
                'providence_date'           => '2000-10-01', 
                'coordinator_name'          => 'jose palacios',
                'type_unit'                 => 'Estadal',
                'country_id'                => 1,
                'state_id'                  => 15,
                'municipality_id'           => 240,


            ],
            [
                'id'                        => 3,
                'name'                      => 'UFEC',
                'providence_administrative' => 'UFEC-001',
                'providence_date'           => '2000-10-01', 
                'coordinator_name'          => 'jose ramirez',
                'type_unit'                 => 'Estadal',
                'country_id'                => 1,
                'state_id'                  => 15,
                'municipality_id'           => 240,


            ],
            [
                'id'                        => 4,
                'name'                      => 'UFEF',
                'providence_administrative' => 'UFEF-001',
                'providence_date'           => '2000-10-01', 
                'coordinator_name'          => 'jose rondon',
                'type_unit'                 => 'Estadal',
                'country_id'                => 1,
                'state_id'                  => 15,
                'municipality_id'           => 240,

            ],
            [
                'id'                        => 5,
                'name'                      => 'UFEB',
                'providence_administrative' => 'UFEB-001',
                'providence_date'           => '2000-10-01', 
                'coordinator_name'          => 'jose Paez',
                'type_unit'                 => 'Estadal',
                'country_id'                => 1,
                'state_id'                  => 15,
                'municipality_id'           => 240,


            ],
        ];

        InspeccionUnit::insert($inspeccionUnit);


        /* $users = User::all();

        foreach($users as $user){
            
            $employee = Employee::create(
                [
                    'administrative_ruling' => 'Conapdis-001-resol',
                    'providence_date' => '1985-10-01',
                    'inspeccion_unit_id' => 1,
                ]
            );

            $user->employee()->sync($employee->id);
        } */

        
        
    }
}
