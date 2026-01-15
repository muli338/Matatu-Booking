@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-semibold text-blue-700 mb-6">Add New Trip</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded mb-6">
            <strong>There were some problems with your input:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.trips.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf

        <div class="mb-4">
            <label for="origin" class="block text-sm font-medium text-gray-700">Origin</label>
            <input type="text" name="origin" id="origin" value="{{ old('origin') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
        </div>

        <div class="mb-4">
            <label for="destination" class="block text-sm font-medium text-gray-700">Destination</label>
            <input type="text" name="destination" id="destination" value="{{ old('destination') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
        </div>

        <div class="mb-4">
            <label for="matatu_id" class="block text-sm font-medium text-gray-700">Matatu</label>
            <select name="matatu_id" id="matatu_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                <option value="">-- Select Matatu --</option>
                @foreach ($matatus as $matatu)
                    <option value="{{ $matatu->id }}" {{ old('matatu_id') == $matatu->id ? 'selected' : '' }}>
                        {{ $matatu->plate_number }} ({{ $matatu->type }})
                    </option>
                @endforeach
            </select>
        </div>

         <div class="mb-4">
            <label for="available_seats" class="block text-sm font-medium text-gray-700">Available Seats</label>
            <input type="text" name="available_seats" id="available_seats" value="{{ old('available_seats') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
        </div>

         <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
        </div>
        <div class="mb-4">
            <label for="departure_time" class="block text-sm font-medium text-gray-700">Departure Time</label>
            <input type="datetime-local" name="departure_time" id="departure_time" value="{{ old('departure_time') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.trips.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded mr-2">Cancel</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">Save Trip</button>
        </div>
    </form>
</div>
@endsection
