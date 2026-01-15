<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use Carbon\Carbon;

class WelcomeController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        $upcomingTrips = Trip::where('departure_time', '>', $now)
                             ->where('available_seats', '>', 0)
                             ->where('status', 'scheduled')
                             ->orderBy('departure_time', 'asc')
                             ->take(5)
                             ->get();

        return view('welcome', compact('upcomingTrips'));
    }
}
