<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionSupply extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'supply_id',
        'quantity',
        'subtotal',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function supply()
    {
        return $this->belongsTo(Supply::class);
    }
}