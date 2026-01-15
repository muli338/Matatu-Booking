<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\PickupStation;
use Illuminate\Http\Request;

class PickupStationController extends Controller
{
    public function create($tripId)
    {
        $trip = Trip::findOrFail($tripId);
        return view('admin.pickup_stations.create', compact('trip'));
    }

    public function store(Request $request, $tripId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        PickupStation::create([
            'trip_id' => $tripId,
            'name' => $request->name,
            'price' => $request->price,
        ]);

        return redirect()->route('admin.trips.index', $tripId)
                         ->with('success', 'Pickup station added successfully!');
    }
}

