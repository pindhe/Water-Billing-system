<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_id',
        'amount_paid',
        'payment_date',
        'payment_reference',
        'payment_method'
    ];

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}
