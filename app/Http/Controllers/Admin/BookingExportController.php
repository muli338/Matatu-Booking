<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;

class BookingExportController extends Controller
{
    public function export(Request $request)
    {
        $date = Carbon::createFromFormat('d-m-Y', $request->input('date'))->toDateString(); // Convert to Y-m-d
        $origin = $request->input('origin');
        $destination = $request->input('destination');

        $bookings = Booking::whereDate('created_at', $date)
            ->whereHas('trip', function ($query) use ($origin, $destination) {
                $query->where('origin', $origin)
                    ->where('destination', $destination);
            })
            ->with(['trip.matatu', 'user'])
            ->get();

        $filename = "Bookings_{$origin}_to_{$destination}_{$date}.xls";

        // Prepare Excel headers
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $heading = [
            "Booking ID",
            "Customer Name",
            "Phone",
            "Origin",
            "Destination",
            "Matatu Plate",
            "Seats Booked",
            "Status",
            "Booked At"
        ];

        echo implode("\t", $heading) . "\n";

        if ($bookings->isEmpty()) {
            echo "No bookings found for this filter.\n";
            exit;
        }

        foreach ($bookings as $booking) {
            echo implode("\t", [
                $booking->id,
                $booking->name ?? 'Guest',
                $booking->phone ?? 'N/A',
                $booking->trip->origin ?? 'N/A',
                $booking->trip->destination ?? 'N/A',
                $booking->trip->matatu->plate_number ?? 'N/A',
                $booking->seats ?? 1,
                $booking->status,
                $booking->created_at->format('d-m-Y H:i'),
            ]) . "\n";
        }

        exit;
    }
}
