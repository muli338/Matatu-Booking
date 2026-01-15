<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    /**
     * Show the booking form for a specific trip.
     */
    public function create(Trip $trip)
    {
        if ($trip->available_seats < 1) {
            return redirect()->route('booking.trips')->with('error', 'No seats available for this trip.');
        }

        return view('passenger.book_trip', compact('trip'));
    }

    /**
     * Store the booking – public passengers (no login, no M-Pesa)
     */
    public function store(Request $request, Trip $trip)
    {
        $request->validate([
            'seats' => 'required|integer|min:1|max:' . $trip->available_seats,
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'pickup_station' => 'required|string',
        ]);

        $total_price = $trip->price * $request->seats;

        $booking = new Booking();
        $booking->user_id = null; // No login required
        $booking->trip_id = $trip->id;
        $booking->seats = $request->seats;
        $booking->seats_booked = $request->seats;
        $booking->total_price = $total_price;
        $booking->pickup_station = $request->pickup_station;
        $booking->status = 'confirmed';
        $booking->name = $request->name;
        $booking->phone = $request->phone;
        $booking->save();

        // Reduce available seats
        $trip->available_seats -= $request->seats;
        $trip->save();

        // Flash booking notification to session
        $request->session()->flash('notification', [
            'plate_number' => $trip->matatu->plate_number ?? 'N/A',
            'departure_time' => $trip->departure_time,
            'message' => "Be at the pickup stations 10 mins before departure time Don't be late!",
            'booking_id' => $booking->id,
        ]);

        return redirect()->route('passenger.notifications')->with('success', 'Booking successful!');
    }

    /**
     * Download booking receipt as PDF.
     */
  public function downloadReceipt($bookingId)
    {
        $booking = Booking::with('trip.matatu', 'user')->findOrFail($bookingId);

        $pdf = Pdf::loadView('passenger.receipt', compact('booking'))
                ->setPaper('a5', 'portrait');

        return $pdf->download('receipt-' . str_replace(' ', '-', $booking->trip->matatu->plate_number ?? 'matatu') . '.pdf');
    }


}
