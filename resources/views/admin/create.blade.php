@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 mt-10 rounded shadow">
    <h2 class="text-xl font-bold mb-4 text-blue-700">Create New Trip</h2>

    <form method="POST" action="{{ route('admin.trips.store') }}">
        @csrf
        <div class="mb-4">
            <label>Origin:</label>
            <input type="text" name="origin" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label>Destination:</label>
            <input type="text" name="destination" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label>Departure Time:</label>
            <input type="datetime-local" name="departure_time" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label>Available Seats:</label>
            <input type="number" name="available_seats" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label>Price (KES):</label>
            <input type="number" name="price" step="0.01" class="w-full border rounded p-2" required>
        </div>
        <div class="mb-4">
            <label>Matatu:</label>
            <select name="matatu_id" class="w-full border rounded p-2">
                <option value="">-- Select Matatu --</option>
                @foreach($matatus as $matatu)
                    <option value="{{ $matatu->id }}">{{ $matatu->plate_number }} ({{ $matatu->type }})</option>
                @endforeach
            </select>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Create Trip</button>
    </form>
</div>
@endsection
