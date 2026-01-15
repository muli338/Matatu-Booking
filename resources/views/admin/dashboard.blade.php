@extends('layouts.admin')

@section('content')
@php
    $hour = now()->format('H');
    $greeting = match(true) {
        $hour < 12 => 'Good morning',
        $hour < 17 => 'Good afternoon',
        default => 'Good evening',
    };
@endphp

<div class="container py-5 animate__animated animate__fadeIn">
    <h2 class="text-3xl font-bold text-gray-700 mb-6 flex items-center gap-2">
        <span class="animate__animated animate__wave animate__infinite">👋</span>
        {{ $greeting }}, {{ Auth::user()->name }}!
    </h2>

    <h3 class="text-xl font-semibold text-blue-700 mb-6">
        <i class="bi bi-speedometer2"></i> Time to Work!
    </h3>

    {{-- Metric Boxes --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-3 bg-white rounded-xl shadow hover:shadow-md transition duration-200 text-center">
            <div class="text-blue-600 text-3xl mb-1">
                <i class="bi bi-bus-front-fill"></i>
            </div>
            <h4 class="text-base font-medium text-gray-600">Total Trips</h4>
            <p class="text-2xl font-bold text-blue-700">{{ $totalTrips }}</p>
        </div>

        <div class="p-3 bg-white rounded-xl shadow hover:shadow-md transition duration-200 text-center">
            <div class="text-green-600 text-3xl mb-1">
                <i class="bi bi-truck-front-fill"></i>
            </div>
            <h4 class="text-base font-medium text-gray-600">Total Matatus</h4>
            <p class="text-2xl font-bold text-green-700">{{ $totalMatatus }}</p>
        </div>

        <div class="p-3 bg-white rounded-xl shadow hover:shadow-md transition duration-200 text-center">
            <div class="text-purple-600 text-3xl mb-1">
                <i class="bi bi-people-fill"></i>
            </div>
            <h4 class="text-base font-medium text-gray-600">Total Users</h4>
            <p class="text-2xl font-bold text-purple-700">{{ $totalUsers }}</p>
        </div>

        <div class="p-3 bg-white rounded-xl shadow hover:shadow-md transition duration-200 text-center">
            <div class="text-red-600 text-3xl mb-1">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <h4 class="text-base font-medium text-gray-600">Total Bookings</h4>
            <p class="text-2xl font-bold text-red-700">{{ $totalBookings }}</p>
        </div>
    </div>

    {{-- Charts --}}
    @if(isset($bookingsByMonth) && isset($tripsByRoute))
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10">
        <div class="bg-white p-4 rounded-xl shadow">
            <h4 class="text-lg font-semibold text-gray-700 mb-2">📈 Bookings per Month</h4>
            <canvas id="bookingsChart" height="200"></canvas>
        </div>

        <div class="bg-white p-4 rounded-xl shadow">
            <h4 class="text-lg font-semibold text-gray-700 mb-2">🛣️ Trips per Route</h4>
            <canvas id="tripsChart" height="200"></canvas>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@if(isset($bookingsByMonth) && isset($tripsByRoute))
<script>
    const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
    const bookingsChart = new Chart(bookingsCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($bookingsByMonth->keys()) !!},
            datasets: [{
                label: 'Bookings',
                data: {!! json_encode($bookingsByMonth->values()) !!},
                fill: false,
                borderColor: 'rgba(59, 130, 246, 1)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    const tripsCtx = document.getElementById('tripsChart').getContext('2d');
    const tripsChart = new Chart(tripsCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($tripsByRoute->keys()) !!},
            datasets: [{
                label: 'Trips',
                data: {!! json_encode($tripsByRoute->values()) !!},
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1']
            }]
        },
        options: {
            responsive: true,
        }
    });
</script>
@endif
@endsection
