<?php

namespace Database\Seeders;

use App\Models\Cargo;
use App\Models\Position;
use App\Models\CompanyType;
use App\Models\TipoEmpresa;
use App\Models\EconomicActivy;
use App\Models\EconomicSector;
use App\Models\OccupationType;
use Illuminate\Database\Seeder;
use App\Models\TipoSectorEmpresa;
use App\Models\ActividadEconomica;

class SelectsTableSeeder extends Seeder
{
    public function run()
    {
        
        /*  
         $tipoEmpresas = TipoEmpresa::all();

         foreach($tipoEmpresas as $tipoEmpresa){
             CompanyType::insert(
                 [
                     'id'    => $tipoEmpresa->id,
                     'name' => $tipoEmpresa->nombre
                 ]
             );
         }
        
         $actividadesEconomicas = ActividadEconomica::all();
 
         foreach($actividadesEconomicas as $actEconomica){
             EconomicActivy::insert(
                 [
                     'id'    => $actEconomica->id,
                     'name' => $actEconomica->nombre
                 ]
             );
         }
        
         $tiposSectorEmpresas = TipoSectorEmpresa::all();
 
         foreach($tiposSectorEmpresas as $tipoSector){
             EconomicSector::insert(
                 [
                     'id'    => $tipoSector->id,
                     'name' => $tipoSector->nombre
                 ]
             );
         }
        
         $cargos = Cargo::all();
 
         foreach($cargos as $cargo){
             Position::insert(
                 [
                     'id'    => $cargo->id,
                     'name'  => $cargo->nombre
                 ]
             );
         } */
 


        $tipoOcupacion = [
            [
                'id'    => 1,
                'name' => 'Comercial',
            ],
            [
                'id'    => 2,
                'name' => 'Industrial',
            ],
            [
                'id'    => 3,
                'name' => 'Oficinas',
            ],
            [
                'id'    => 4,
                'name' => 'Educacional',
            ],
            [
                'id'    => 5,
                'name' => 'Recreativo',
            ],
            [
                'id'    => 6,
                'name' => 'Asistencial',
            ],
            [
                'id'    => 7,
                'name' => 'Alojamiento Turístico',
            ],
            [
                'id'    => 8,
                'name' => 'Sitio de Reunión',
            ],
            [
                'id'    => 9,
                'name' => 'Estacionamiento para vehículos',
            ],
        ];

        OccupationType::insert($tipoOcupacion);

        
    }
}
