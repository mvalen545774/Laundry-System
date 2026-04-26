<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        Service::create([
            'service_name' => 'Wash and Fold',
            'price' => 50.00,
        ]);

        Service::create([
            'service_name' => 'Dry Cleaning',
            'price' => 100.00,
        ]);
    }
}