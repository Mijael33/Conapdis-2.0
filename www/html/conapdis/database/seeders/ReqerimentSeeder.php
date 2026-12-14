<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RequirementTraining;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ReqerimentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $requeriments = [
            'Salón',
            'Auditorio',
            'Video beam',
            'Laptop',
            'Pc',
            'Cornetas',
            'Pantalla',
            'Pizarra acrílica',
            'Marcadores'
                    ];

        foreach ($requeriments as $name) {
            RequirementTraining::create([
                'name' => $name,
            ]);
        }
    }
}
