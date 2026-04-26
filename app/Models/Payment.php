<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'amount',
        'payment_date',
        'payment_status',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}