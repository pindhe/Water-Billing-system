<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'zone',
        'distribution_date',
        'consumer_count',
        'status',
        'distribution_method',
        'total_water_distributed',
        'notes',
    ];
}
