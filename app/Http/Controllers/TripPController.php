<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TripPController extends Controller
{
    public function index()
{
    $now = Carbon::now(); // Local time now, respecting timezone

    // Mark trips as departed if time has passed
    Trip::where('status', 'scheduled')
        ->where('departure_time', '<=', $now)
        ->update(['status' => 'departed']);

    // Only show future trips
    $trips = Trip::where('departure_time', '>', $now)
        ->where('status', 'scheduled')
        ->where('available_seats', '>', 0)
        ->orderBy('departure_time')
        ->get();

    return view('passenger.trips', compact('trips'));
}
}
