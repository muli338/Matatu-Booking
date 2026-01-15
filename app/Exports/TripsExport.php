<?php
namespace App\Exports;

use App\Models\Trip;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class TripsExport implements FromView
{
    protected $groupBy;

    public function __construct($groupBy = 'daily')
    {
        $this->groupBy = $groupBy;
    }

    public function view(): View
    {
        $now = Carbon::now();
        $query = Trip::with('matatu')->orderBy('departure_time', 'desc');

        if ($this->groupBy === 'monthly') {
            $query->whereMonth('departure_time', $now->month)
                  ->whereYear('departure_time', $now->year);
        } elseif ($this->groupBy === 'yearly') {
            $query->whereYear('departure_time', $now->year);
        } else {
            $query->whereDate('departure_time', $now->toDateString());
        }

        $trips = $query->get();

        return view('admin.trips.exports.trips_export', [
            'trips' => $trips,
        ]);
    }
}
