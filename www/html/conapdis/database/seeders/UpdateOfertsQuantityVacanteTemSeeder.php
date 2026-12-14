<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateOfertsQuantityVacanteTemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Actualizar todos los registros existentes para que quantity_vacante_tem tenga el mismo valor que quantity
        DB::table('oferts')->update([
            'quantity_vacante_tem' => DB::raw('quantity')
        ]);
        
        $this->command->info('Se ha actualizado el campo quantity_vacante_tem en la tabla oferts.');
    }
}
