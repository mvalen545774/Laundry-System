<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        Payment::create([
            'transaction_id' => 1,
            'amount' => 100.00,
            'payment_date' => now(),
            'payment_status' => 'Pending',
        ]);

        Payment::create([
            'transaction_id' => 2,
            'amount' => 100.00,
            'payment_date' => now(),
            'payment_status' => 'Paid',
        ]);
    }
}