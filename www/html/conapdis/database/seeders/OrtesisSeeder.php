<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;

class OrtesisSeeder extends Seeder
{
    public function run()
    {
        $ortesis = [
            'Plantillas ortopédicas',
            'Órtesis de pie y tobillo (AFO)',
            'Órtesis de rodilla (como rodilleras)',
            'Órtesis de cadera',
            'Férulas y arneses para piernas',
            'Órtesis de mano (férulas, inmovilizadores de dedo)',
            'Órtesis de muñeca (muñequeras)',
            'Órtesis de codo (straps epicondilares, férulas)',
            'Órtesis de hombro (cabestrillos, férula aeroplano)',
            'Collarín cervical',
            'Faja lumbar o dorsolumbar',
            'Braces deportivos',
            'Órtesis para parálisis o debilidad muscular',
            'Órtesis estabilizadoras de fracturas',
            'Órtesis para rehabilitación postquirúrgica',
        ];

        foreach ($ortesis as $nombre) {
            DB::table('ortesis')->insert([
                'name' => $nombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
