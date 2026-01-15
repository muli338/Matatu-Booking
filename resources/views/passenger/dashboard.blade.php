@extends('layouts.passenger')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}</h1>
    <p class="text-gray-600 mb-4">This is your passenger dashboard.</p>
    <a href="{{ route('passenger.trips') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Quick Book a Trip</a>
@endsection
