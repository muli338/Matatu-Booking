<?php

namespace App\Http\Controllers\Passenger;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Matatu;
use App\Models\Booking;

class PassengerController extends Controller
{
    public function dashboard()
    {
        // Fetch all available trips ordered by departure time
        $trips = Trip::orderBy('departure_time', 'asc')->get();

        // Pass the trips to the dashboard view
        return view('passenger.dashboard', compact('trips'));
    }

    public function bookings()
    {
        return view('passenger.bookings');
    }

    public function trips()
    {
        return view('passenger.trips');
    }

    public function profile()
    {
        return view('passenger.profile');
    }

    public function notifications()
    {
        return view('passenger.notifications');
    }
}
