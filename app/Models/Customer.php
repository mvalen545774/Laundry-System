<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'first_name',
        'middle_name',
        'last_name',
        'contact_number',
    ];

    // Relationship: Customer has many Transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Helper: Get full name
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }
}