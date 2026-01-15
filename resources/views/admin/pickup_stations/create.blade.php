@extends('layouts.admin')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-blue-700">Add Pickup Station for Trip: {{ $trip->route }}</h2>

    <form action="{{ route('admin.pickup-stations.store', $trip->id) }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Station Name</label>
            <input type="text" name="name" id="name"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                   required placeholder="e.g. Kenol, Maragua, Sabasaba">
        </div>

        <div class="mb-4">
            <label for="price" class="block text-sm font-medium text-gray-700">Price from this Station (KES)</label>
            <input type="number" name="price" id="price" step="0.01"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">
            Add Pickup Station
        </button>
    </form>
</div>
@endsection
