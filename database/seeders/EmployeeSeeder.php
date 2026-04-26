<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        Employee::create([
            'first_name' => 'Alice',
            'middle_name' => 'B',
            'last_name' => 'Johnson',
            'role' => 'Manager',
        ]);

        Employee::create([
            'first_name' => 'Bob',
            'middle_name' => '',
            'last_name' => 'Wilson',
            'role' => 'Staff',
        ]);
    }
}