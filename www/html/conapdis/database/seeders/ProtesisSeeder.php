<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;

class ProtesisSeeder extends Seeder
{
    public function run()
    {
        $protesis = [
            'Prótesis transtibial (por debajo de la rodilla)',
            'Prótesis transfemoral (por encima de la rodilla)',
            'Prótesis para amputación de pie',
            'Prótesis transradial (antebrazo)',
            'Prótesis transhumeral (brazo, por encima del codo)',
            'Prótesis de mano o dedo',
            'Prótesis de cadera',
            'Prótesis de rodilla',
            'Prótesis de codo',
            'Prótesis de hombro',
            'Prótesis de tobillo',
            'Prótesis auditivas (como implantes cocleares)',
            'Prótesis oculares',
        ];

        foreach ($protesis as $nombre) {
            DB::table('protesis')->insert([
                'name' => $nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
