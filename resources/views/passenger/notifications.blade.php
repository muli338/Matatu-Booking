@extends('layouts.passenger')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white rounded-xl shadow-md mt-10">
    <h2 class="text-2xl font-bold mb-4 text-green-700 text-center">Booking Confirmed</h2>

    @if(!empty($notification) && is_array($notification))
        <div class="space-y-3 text-gray-700">
            @if(isset($notification['plate_number']))
                <div><strong>Matatu Number Plate:</strong> {{ $notification['plate_number'] }}</div>
            @endif

            @if(isset($notification['departure_time']))
                <div><strong>Departure Time:</strong> 
                    {{ \Carbon\Carbon::parse($notification['departure_time'])->format('h:i A, d M Y') }}
                </div>
            @endif

            @if(isset($notification['message']))
                <div class="text-blue-600 font-semibold">{{ $notification['message'] }}</div>
            @endif
        </div>

        @if(isset($notification['booking_id']))
            <div class="mt-6 text-center">
                <a href="{{ route('passenger.receipt.download', $notification['booking_id']) }}"
                   class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-200">
                    Download Receipt
                </a>
            </div>
        @endif

    @else
        <p class="text-center text-gray-500">No notifications found.</p>
    @endif
</div>
@endsection
