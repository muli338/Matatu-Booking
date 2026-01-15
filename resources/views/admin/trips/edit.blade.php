@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-xl mt-8">
    <h2 class="text-2xl font-bold text-blue-700 mb-6">Edit Trip</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-md">
            <strong>Whoops!</strong> There were some problems with your input:
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.trips.update', $trip->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700">Origin</label>
            <input type="text" name="origin" value="{{ old('origin', $trip->origin) }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Destination</label>
            <input type="text" name="destination" value="{{ old('destination', $trip->destination) }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Matatu</label>
            <select name="matatu_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">-- Select Matatu --</option>
                @foreach($matatus as $matatu)
                    <option value="{{ $matatu->id }}" {{ $trip->matatu_id == $matatu->id ? 'selected' : '' }}>
                        {{ $matatu->plate_number }} ({{ $matatu->type }})
                    </option>
                @endforeach
            </select>
        </div>

         <div>
            <label class="block text-sm font-medium text-gray-700">Available Seats</label>
            <input type="number" name="available_seats" value="{{ old('available_seats', $trip->available_seats) }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

         <div>
            <label class="block text-sm font-medium text-gray-700">price</label>
            <input type="number" name="price" value="{{ old('price', $trip->price) }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Departure Time</label>
            <input type="datetime-local" name="departure_time"
                value="{{ old('departure_time', \Carbon\Carbon::parse($trip->departure_time)->format('Y-m-d\TH:i')) }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                Update Trip
            </button>
        </div>
    </form>
</div>
@endsection
