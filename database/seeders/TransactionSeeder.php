<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        $transaction1 = Transaction::create([
            'customer_id' => 1,
            'employee_id' => 1,
            'transaction_date' => now(),
            'status' => 'Pending',
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction1->id,
            'service_id' => 1,
            'quantity' => 2,
            'subtotal' => 100.00,
        ]);

        $transaction2 = Transaction::create([
            'customer_id' => 2,
            'employee_id' => 2,
            'transaction_date' => now(),
            'status' => 'Paid',
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction2->id,
            'service_id' => 2,
            'quantity' => 1,
            'subtotal' => 100.00,
        ]);
    }
}