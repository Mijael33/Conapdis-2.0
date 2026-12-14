<?php

namespace Database\Seeders;

use App\Models\BusineStatus;
use App\Models\TaskStatus;
use Illuminate\Database\Seeder;

class TaskStatusTableSeeder extends Seeder
{
    public function run()
    {
        $taskStatuses = [
            [
                'id'   => 1,
                'name' => 'Planificado',
            ],
            [
                'id'   => 2,
                'name' => 'En Proceso',
            ],
            [
                'id'   => 3,
                'name' => 'Cerrado',
            ],
        ];

       /*  TaskStatus::insert($taskStatuses);

        $busineStatus = [
            [
                'id'   => 1,
                'title' => 'pending',
            ],
            [
                'id'   => 2,
                'title' => 'registered',
            ],
            [
                'id'   => 3,
                'title' => 'inspection_request',
            ],
            [
                'id'   => 4,
                'title' => 'document_aproved',
            ],
            [
                'id'   => 5,
                'title' => 'certificate_pending',
            ],
            [
                'id'   => 6,
                'title' => 'certificate_aproved',
            ],
        ];

        BusineStatus::insert($busineStatus); */
        
    }
}
