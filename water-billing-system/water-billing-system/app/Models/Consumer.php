<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Consumer extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name','email','password','phone','address','meter_number','zone'];
    protected $hidden = ['password'];

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
