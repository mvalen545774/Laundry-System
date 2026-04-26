<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'employee_id',
        'transaction_date',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function supplies()
    {
        return $this->hasMany(TransactionSupply::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Total = Services + Supplies
    public function getTotalAmountAttribute()
    {
        $serviceTotal = $this->details->sum('subtotal');
        $supplyTotal  = $this->supplies->sum('subtotal');
        return $serviceTotal + $supplyTotal;
    }
}