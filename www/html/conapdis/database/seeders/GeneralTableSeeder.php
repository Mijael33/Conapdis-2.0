<?php

namespace Database\Seeders;

use App\Models\Pais;
use App\Models\State;
use App\Models\Estado;
use App\Models\Country;
use App\Models\Municipio;
use App\Models\Parroquia;

use Illuminate\Database\Seeder;
use App\Models\Municipality;
use App\Models\Parish;

class GeneralTableSeeder extends Seeder
{
    public function run()
    {
        
         /* Pais */
         /* $paises = Pais::all();

         foreach($paises as $pais){
             Country::insert(
                 [
                     'id'    => $pais->id,
                     'name'  => $pais->nombre
                 ]
             );
         } */

         /* Estados */
         /* $estados = Estado::all();

         foreach($estados as $estado){
             State::insert(
                 [
                     'id'           => $estado->id,
                     'name'         => $estado->nombre,
                     'country_id'   => $estado->pais_id
                 ]
             );
         } */

         /* Municipios */
        /*  $municipios = Municipio::all();

         foreach($municipios as $municipio){
            Municipality::insert(
                 [
                     'id'           => $municipio->id,
                     'name'         => $municipio->nombre,
                     'state_id'     => $municipio->estado_id,
                 ]
             );
         } */

         /* Parroquias */
         /* $parroquias = Parroquia::all();

         foreach($parroquias as $parroquia){
             Parish::insert(
                 [
                     'id'       => $parroquia->id,
                     'name'     => $parroquia->nombre,
                     'municipality_id'     => $parroquia->municipio_id,
                 ]
             );
         }
          */

        
    }
}
