<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PendingPayment;

class PendingPaymentsSeeder extends Seeder
{
    public function run()
    {
        PendingPayment::create([
            'busine_id' => 1,
            'payable_type' => 'App\\Models\\SingleRegistration',
            'payable_id' => 1,
            'description' => 'Registro único de empresa',
            'amount' => 120.50,
            'status' => 'pending',
        ]);
        PendingPayment::create([
            'busine_id' => 1,
            'payable_type' => 'App\\Models\\SanctioningTicket',
            'payable_id' => 2,
            'description' => 'Boleta sancionatoria',
            'amount' => 80.00,
            'status' => 'pending',
        ]);
        PendingPayment::create([
            'busine_id' => 2,
            'payable_type' => 'App\\Models\\SingleRegistration',
            'payable_id' => 3,
            'description' => 'Registro único de empresa',
            'amount' => 150.00,
            'status' => 'paid',
        ]);
    }
}
