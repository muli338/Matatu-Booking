<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'trip.matatu'])->latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function downloadFullReceipt($trip_id)
    {
        $trip = Trip::with(['matatu', 'bookings'])->findOrFail($trip_id);

        if ($trip->available_seats > 0) {
            return back()->with('error', 'Matatu is not fully booked yet.');
        }

        $bookings = $trip->bookings;

        if ($bookings->isEmpty()) {
            return back()->with('error', 'No bookings found for this trip.');
        }

        $pdf = Pdf::loadView('admin.bookings.full_receipt', compact('trip', 'bookings'))
                ->setPaper('a5', 'portrait');

        return $pdf->download('receipt-' . str_replace(' ', '-', $trip->matatu->plate_number) . '.pdf');
    }

    
}
