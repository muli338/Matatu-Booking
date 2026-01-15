<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupStation extends Model
{

 protected $fillable = ['trip_id', 'name', 'price'];
    public function trip()
{
    return $this->belongsTo(Trip::class);
}

}
