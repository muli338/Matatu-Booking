@extends('layouts.passenger')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <h2 class="text-3xl font-bold text-blue-700 mb-6">Available Trips</h2>

    @if ($trips->isEmpty())
        <div class="text-center text-gray-600 text-lg">
            🚐 No trips available, but coming soon!
        </div>
    @else
        @foreach ($trips as $trip)
            <div class="bg-white border border-blue-100 rounded-xl shadow-md p-5 mb-5">
                <div class="text-xl font-semibold text-blue-800">
                    {{ $trip->origin }} → {{ $trip->destination }}
                </div>
                <div class="text-gray-600">
                    Departure: {{ $trip->departure_time }}<br>
                    Available Seats: {{ $trip->available_seats }}<br>
                    Price Per Seat: <span class="text-green-600 font-bold">KES {{ $trip->price }}</span>
                </div>
                <a href="{{ route('booking.create', $trip->id) }}"
                   class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Book Now
                </a>
            </div>
        @endforeach
    @endif
</div>
@endsection
