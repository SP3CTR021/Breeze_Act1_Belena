<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['name', 'type', 'capacity', 'price_per_night', 'status'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}