<?php

namespace App\Models;
use App\Models\Matatu;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'origin',
        'destination',
        'departure_time',
        'available_seats',
        'seats',
        'price',
        'matatu_id',
        'name',
    ];
    public function matatu()
{
    return $this->belongsTo(Matatu::class);
}

public function pickupStations()
{
    return $this->hasMany(PickupStation::class);
}
public function bookings()
    {
        return $this->hasMany(Booking::class);
    }


}

