<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeterReading extends Model
{
    use HasFactory;

    protected $fillable = ['consumer_id', 'previous_reading', 'current_reading', 'reading_date'];

    public function consumer()
    {
        return $this->belongsTo(Consumer::class);
    }
}
