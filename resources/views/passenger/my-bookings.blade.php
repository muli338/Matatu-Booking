@extends('layouts.passenger')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <h2 class="text-3xl font-bold text-blue-700 mb-6 text-center">My Bookings</h2>

    @foreach ($bookings as $booking)
        <div class="bg-white border border-blue-100 rounded-xl p-4 shadow-sm hover:shadow-md transition duration-300 mb-4">
            <div class="text-lg text-blue-800 font-semibold">
                {{ $booking->trip->origin }} → {{ $booking->trip->destination }}
            </div>
            <div class="text-gray-600 text-sm">
                Departure: {{ $booking->trip->departure_time }}<br>
                Seats Booked: {{ $booking->seats_booked }}<br>
                Status: <span class="text-green-600 font-medium">{{ ucfirst($booking->status) }}</span>
            </div>
        </div>
    @endforeach
</div>
@endsection
