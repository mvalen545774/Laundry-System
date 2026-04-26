<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        Customer::create([
            'customer_code' => 'CUST001',
            'first_name' => 'John',
            'middle_name' => 'Doe',
            'last_name' => 'Smith',
            'contact_number' => '09123456789',
        ]);

        Customer::create([
            'customer_code' => 'CUST002',
            'first_name' => 'Jane',
            'middle_name' => '',
            'last_name' => 'Doe',
            'contact_number' => '09876543210',
        ]);
    }
}