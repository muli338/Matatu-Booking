@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6 text-center">🚌 Bookings Grouped by Date and Route</h1>

    @php
        $groupedByDate = $bookings->groupBy(fn($b) => $b->created_at->format('d M Y'));
    @endphp

    @forelse ($groupedByDate as $date => $dailyBookings)
        <div class="mb-12">
            <h2 class="text-lg sm:text-xl font-semibold text-blue-700 mb-4">📅 Date: {{ $date }}</h2>

            @php
                $groupedByRoute = $dailyBookings->groupBy(fn($b) => $b->trip->origin . ' → ' . $b->trip->destination);
            @endphp

            @foreach ($groupedByRoute as $route => $routeBookings)
                <div class="mb-6">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-2">🚐 Route: {{ $route }}</h3>

                    @php
                        $groupedByPlate = $routeBookings->groupBy(fn($b) => $b->trip->matatu->plate_number ?? 'N/A');
                    @endphp

                    @foreach ($groupedByPlate as $plateNumber => $plateBookings)
                        <div class="mb-4 p-4 border rounded bg-gray-50">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-3 gap-2">
                                <h4 class="text-sm sm:text-base font-semibold text-gray-700">🚘 Matatu: {{ $plateNumber }}</h4>

                                <div class="flex flex-wrap gap-2">
                                    <form action="{{ route('admin.bookings.export') }}" method="POST" class="inline-block">
                                        @csrf
                                        <input type="hidden" name="date" value="{{ \Carbon\Carbon::createFromFormat('d M Y', $date)->format('d-m-Y') }}">
                                        <input type="hidden" name="origin" value="{{ explode(' → ', $route)[0] }}">
                                        <input type="hidden" name="destination" value="{{ explode(' → ', $route)[1] }}">
                                        <input type="hidden" name="plate_number" value="{{ $plateNumber }}">
                                        <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm">
                                            Export to Excel
                                        </button>
                                    </form>

                                    @php $trip = $plateBookings->first()->trip; @endphp
                                    @if($trip && $trip->available_seats == 0)
                                        <a href="{{ route('admin.bookings.full-receipt', $trip->id) }}"
                                           class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-sm">
                                            Full Receipt
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full table-auto text-sm">
                                    <thead class="bg-blue-100 text-blue-800">
                                        <tr>
                                            <th class="px-4 py-2 text-left">#</th>
                                            <th class="px-4 py-2 text-left">Customer Name</th>
                                            <th class="px-4 py-2 text-left">Customer Number</th>
                                            <th class="px-4 py-2 text-left">Seats Booked</th>
                                            <th class="px-4 py-2 text-left">Pickup Station</th>
                                            <th class="px-4 py-2 text-left">Available Seats</th>
                                            <th class="px-4 py-2 text-left">Status</th>
                                            <th class="px-4 py-2 text-left">Booked At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($plateBookings as $booking)
                                            <tr class="border-b hover:bg-gray-100">
                                                <td class="px-4 py-2">{{ $booking->id }}</td>
                                                <td class="px-4 py-2">{{ $booking->name ?? 'N/A' }}</td>
                                                <td class="px-4 py-2">{{ $booking->phone ?? 'N/A' }}</td>
                                                <td class="px-4 py-2">{{ $booking->seats_booked }}</td>
                                                <td class="px-4 py-2">{{ $booking->pickup_station }}</td>
                                                <td class="px-4 py-2">{{ $booking->trip->available_seats ?? 'N/A' }}</td>
                                                <td class="px-4 py-2">{{ ucfirst($booking->status) }}</td>
                                                <td class="px-4 py-2">{{ $booking->created_at->format('h:i A') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @empty
        <p class="text-gray-500 text-center">No bookings found.</p>
    @endforelse
</div>
@endsection
