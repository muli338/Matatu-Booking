<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Trip, Matatu, User, Booking};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Bookings per Month
        $bookingsByMonth = Booking::selectRaw(
                "DATE_FORMAT(created_at, '%M') as month, MONTH(created_at) as month_num, COUNT(*) as count"
            )
            ->groupBy('month', 'month_num')
            ->orderBy('month_num')
            ->pluck('count', 'month');

        // Trips per Origin Route
        $tripsByRoute = Trip::select('origin', DB::raw('COUNT(*) as count'))
            ->groupBy('origin')
            ->pluck('count', 'origin');

        return view('admin.dashboard', [
            'totalTrips'      => Trip::whereDate('created_at', $today)->count(),      // Only today's trips
            'totalMatatus'    => Matatu::count(),                                     // All-time matatus
            'totalUsers'      => User::count(),                                       // All-time users
            'totalBookings'   => Booking::whereDate('created_at', $today)->count(),   // Only today's bookings
            'bookingsByMonth' => $bookingsByMonth,
            'tripsByRoute'    => $tripsByRoute,
        ]);
    }
}
