<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supply extends Model
{
    use HasFactory;

    protected $fillable = [
        'supply_name',
        'price',
        'stock',
        'unit',
    ];

    public function transactionSupplies()
    {
        return $this->hasMany(TransactionSupply::class);
    }
}