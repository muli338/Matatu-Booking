@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🛣️ Manage Trips</h1>
        <a href="{{ route('admin.trips.create') }}"
           class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            <i class="bi bi-plus-circle mr-2"></i> Add Trip
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 flex items-center gap-2">
        <a href="{{ route('admin.trips.index', ['status' => 'scheduled']) }}"
           class="px-4 py-1.5 text-sm font-medium rounded-full no-underline
                  {{ request('status') == 'scheduled' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Scheduled
        </a>

        <a href="{{ route('admin.trips.index', ['status' => 'departed']) }}"
           class="px-4 py-1.5 text-sm font-medium rounded-full no-underline
                  {{ request('status') == 'departed' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            Departed
        </a>

        <a href="{{ route('admin.trips.index') }}"
           class="px-4 py-1.5 text-sm font-medium rounded-full no-underline
                  {{ request('status') == null ? 'bg-gray-800 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            All
        </a>
    </div>

    @php
        $groupedTrips = $trips->groupBy(function($trip) {
            return \Carbon\Carbon::parse($trip->departure_time)->format('d M Y');
        });
    @endphp

    <!-- Export by Route Filters -->
    <form action="{{ route('admin.trips.export') }}" method="GET" class="bg-white p-4 rounded shadow mb-6 flex flex-wrap gap-4 items-end">
        @csrf
        <div>
            <label for="range" class="block text-sm font-medium text-gray-700 mb-1">Export Range</label>
            <select name="range" id="range" class="w-48 border-gray-300 rounded px-3 py-2">
                <option value="daily">All Trips</option>
                <option value="monthly">Monthly</option>
                <option value="yearly">Yearly</option>
            </select>
        </div>

        <div>
            <label for="origin" class="block text-sm font-medium text-gray-700 mb-1">Origin</label>
            <input type="text" name="origin" id="origin" placeholder="e.g. Nairobi" class="w-48 border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <label for="destination" class="block text-sm font-medium text-gray-700 mb-1">Destination</label>
            <input type="text" name="destination" id="destination" placeholder="e.g. Mombasa" class="w-48 border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Select Date</label>
            <input type="date" name="date" id="date" class="w-48 border-gray-300 rounded px-3 py-2">
        </div>

        <div>
            <button type="submit"
                class="inline-flex items-center bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                <i class="bi bi-file-earmark-excel mr-2"></i> Export Excel
            </button>
        </div>
    </form>


    @forelse ($groupedTrips as $date => $group)
        <h2 class="text-xl font-semibold text-gray-700 mt-8 mb-2">{{ $date }}</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto text-sm text-left text-gray-700 mb-6">
                <thead class="bg-gray-100 text-gray-600 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Origin</th>
                        <th class="px-6 py-3">Destination</th>
                        <th class="px-6 py-3">Matatu</th>
                        <th class="px-6 py-3">Available Seats</th>
                        <th class="px-6 py-3">Departure Time</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($group as $trip)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4">{{ $trip->id }}</td>
                            <td class="px-6 py-4">{{ $trip->origin }}</td>
                            <td class="px-6 py-4">{{ $trip->destination }}</td>
                            <td class="px-6 py-4">{{ optional($trip->matatu)->plate_number ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $trip->available_seats }}</td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($trip->departure_time)->format('h:i A') }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.trips.edit', $trip->id) }}"
                                   class="text-blue-600 hover:underline">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.trips.destroy', $trip->id) }}"
                                      method="POST" class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this trip?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div class="text-center text-gray-500 mt-10">No trips found.</div>
    @endforelse
</div>
@endsection
