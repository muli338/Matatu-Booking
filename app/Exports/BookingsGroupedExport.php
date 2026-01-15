<?php
namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class BookingsGroupedExport implements FromView
{
    protected $group;

    public function __construct($group)
    {
        $this->group = $group; // daily, monthly, yearly
    }

    public function view(): View
    {
        $query = Booking::with(['trip' => function ($q) {
            $q->select('id', 'origin', 'destination', 'departure_time');
        }])->get()->groupBy(function ($booking) {
            $departure = $booking->trip->departure_time;

            return match ($this->group) {
                'daily' => \Carbon\Carbon::parse($departure)->format('Y-m-d'),
                'monthly' => \Carbon\Carbon::parse($departure)->format('Y-m'),
                'yearly' => \Carbon\Carbon::parse($departure)->format('Y'),
                default => 'Unknown',
            };
        });

        return view('admin.exports.grouped_bookings', [
            'groupedBookings' => $query,
            'groupType' => $this->group
        ]);
    }
}
