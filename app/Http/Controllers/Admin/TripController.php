<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Matatu;
use Carbon\Carbon;

class TripController extends Controller
{
   public function index(Request $request)
{
    $status = $request->input('status');
    $filter = $request->input('filter');
    $now = Carbon::now();

    $trips = Trip::with('matatu');

    if ($status === 'scheduled') {
        $trips->where('departure_time', '>', $now);
    } elseif ($status === 'departed') {
        $trips->where('departure_time', '<=', $now);

        switch ($filter) {
            case 'today':
                $trips->whereDate('departure_time', now()->toDateString());
                break;
            case 'yesterday':
                $trips->whereDate('departure_time', now()->subDay()->toDateString());
                break;
            case 'this_week':
                $trips->whereBetween('departure_time', [
                    now()->startOfWeek(), now()->endOfWeek()
                ]);
                break;
            case 'this_month':
                $trips->whereBetween('departure_time', [
                    now()->startOfMonth(), now()->endOfMonth()
                ]);
                break;
        }
    }

    $trips = $trips->orderBy('departure_time', 'desc')->get();

    return view('admin.trips.index', compact('trips', 'status', 'filter'));
}



    public function create()
    {
        $matatus = \App\Models\Matatu::all();
        return view('admin.trips.create', compact('matatus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'origin' => 'required',
            'destination' => 'required',
            'departure_time' => 'required|date',
            'available_seats' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'matatu_id' => 'nullable|exists:matatus,id'
        ]);

        Trip::create($request->all());

        return redirect()->route('admin.trips.index')->with('success', 'Trip created successfully.');
    }

    // ... implement edit, update, destroy similarly
    public function edit($id)
{
    $trip = Trip::findOrFail($id);
    $matatus = Matatu::all();
    return view('admin.trips.edit', compact('trip', 'matatus'));
}
public function update(Request $request, $id)
{
    $trip = Trip::findOrFail($id);

    $validated = $request->validate([
        'origin' => 'required|string|max:255',
        'destination' => 'required|string|max:255',
        'matatu_id' => 'nullable|exists:matatus,id',
        'departure_time' => 'required|date',
    ]);

    $trip->update($validated);

    return redirect()->route('admin.trips.index')
                     ->with('success', 'Trip updated successfully.');
}
public function destroy($id)
{
    $trip = Trip::findOrFail($id);
    $trip->delete();

    return redirect()->route('admin.trips.index')
                     ->with('success', 'Trip deleted successfully.');
}

}
