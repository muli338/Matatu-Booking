<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trip;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TripExportController extends Controller
{
    public function export(Request $request)
    {
        $range = $request->input('range', 'daily');
        $origin = $request->input('origin');
        $destination = $request->input('destination');
        $date = $request->input('date'); // should be YYYY-MM-DD

        $query = Trip::query();

        if ($origin) {
            $query->where('origin', 'like', '%' . $origin . '%');
        }

        if ($destination) {
            $query->where('destination', 'like', '%' . $destination . '%');
        }

        if ($date) {
            $carbonDate = Carbon::parse($date);
            if ($range == 'daily') {
                $query->whereDate('departure_time', $carbonDate);
            } elseif ($range == 'monthly') {
                $query->whereMonth('departure_time', $carbonDate->month)
                      ->whereYear('departure_time', $carbonDate->year);
            } elseif ($range == 'yearly') {
                $query->whereYear('departure_time', $carbonDate->year);
            }
        }

        $trips = $query->get();

        // Create CSV content
        $csv = "ID,Origin,Destination,Matatu,Available Seats,Departure Time\n";
        foreach ($trips as $trip) {
            $csv .= implode(",", [
                $trip->id,
                $trip->origin,
                $trip->destination,
                optional($trip->matatu)->plate_number ?? 'N/A',
                $trip->available_seats,
                Carbon::parse($trip->departure_time)->toDateTimeString()
            ]) . "\n";
        }

        $filename = 'Trips_' . $range . '_' . now()->format('Y_m_d_H_i_s') . '.csv';

        return Response::make(rtrim($csv, "\n"), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
