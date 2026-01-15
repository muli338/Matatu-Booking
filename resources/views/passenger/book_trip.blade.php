@extends('layouts.passenger')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-4 text-blue-700 text-center">MTN SACCO BOOKING ({{ $trip->origin }} → {{ $trip->destination }})</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('booking.store', $trip->id) }}">
        @csrf

        <!-- 👤 Customer Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" name="name" id="name"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                required placeholder="John Muli">
        </div>

        <!-- 🪑 Number of Seats -->
        <div class="mb-4">
            <label for="seats" class="block text-sm font-medium text-gray-700">
                Number of Seats (Available: {{ $trip->available_seats }})
            </label>
            <input type="number" name="seats" id="seats" min="1" max="{{ $trip->available_seats }}"
                value="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        </div>

        <!-- 🚏 Pickup Station -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Pickup Station</label>
            <div class="grid grid-cols-2 gap-2">
                @php
                    $stations = ['Nairobi', 'Muranga', 'Mukuyu', 'Mbombo', 'Maragua Highway', 'Kaharati', 'Sabasaba', 'Kenol'];
                @endphp

                @foreach ($stations as $station)
                    <label class="flex items-center space-x-2">
                        <input type="radio" name="pickup_station" value="{{ $station }}" required class="text-blue-600">
                        <span>{{ $station }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- 💰 Trip Cost Info -->
        <div class="mb-4 text-green-600 font-bold">
            Price per Seat: KES {{ $trip->price }}
        </div>

        <div class="mb-4 font-bold">
            Total Price: <span id="total">KES {{ $trip->price }}</span>
        </div>

        <!-- 📱 Phone -->
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number (MPESA PAYMENT NUMBER)</label>
            <input type="text" name="phone" id="phone"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        </div>

        <!-- Hidden -->
        <input type="hidden" name="trip_id" value="{{ $trip->id }}">
        <input type="hidden" name="price_per_seat" id="price_per_seat" value="{{ $trip->price }}">

        <!-- ✅ Submit -->
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">
            Confirm Booking (To Pay)
        </button>
    </form>
</div>

<script>
    const pricePerSeat = {{ $trip->price }};
    const seatInput = document.getElementById('seats');
    const totalEl = document.getElementById('total');

    seatInput.addEventListener('input', function () {
        const count = parseInt(seatInput.value) || 1;
        totalEl.textContent = 'KES ' + (count * pricePerSeat);
    });
</script>
@endsection
