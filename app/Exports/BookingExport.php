<?php

namespace App\Exports;

use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\View as ViewFacade;

class BookingExport implements FromView
{
    protected $date;
    protected $route;

    public function __construct($date, $route)
    {
        $this->date = $date;
        $this->route = $route;
    }

    public function view(): View
    {
        $bookings = Booking::with('trip', 'trip.matatu')
            ->whereDate('created_at', $this->date)
            ->whereHas('trip', function ($query) {
                $parts = explode(' → ', $this->route);
                $query->where('origin', $parts[0] ?? '')
                      ->where('destination', $parts[1] ?? '');
            })
            ->get();

        return ViewFacade::make('exports.bookings', [
            'bookings' => $bookings,
            'date' => $this->date,
            'route' => $this->route,
        ]);
    }
}
