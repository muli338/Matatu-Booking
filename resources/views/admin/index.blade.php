@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between mb-4">
        <h2 class="text-2xl font-bold text-blue-700">Matatus</h2>
        <a href="{{ route('admin.matatus.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Matatu</a>
    </div>

    @foreach ($matatus as $matatu)
        <div class="bg-white shadow rounded p-4 mb-4">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-semibold text-lg">{{ $matatu->plate_number }}</h3>
                    <p class="text-sm text-gray-600">{{ $matatu->type }} - {{ $matatu->capacity }} seats</p>
                </div>
                <div class="space-x-2">
                    <a href="{{ route('admin.matatus.edit', $matatu) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.matatus.destroy', $matatu) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline"
                            onclick="return confirm('Delete this matatu?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
