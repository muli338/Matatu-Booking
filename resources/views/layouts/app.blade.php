<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Passenger - Matatu Booking System</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/heroicons@2.0.16/dist/24/solid.js"></script> {{-- Heroicons --}}

</head>

<body class="bg-gray-100 text-gray-900 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white p-4 shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-bold">🚌 Matatu Booking</a>
            <div class="space-x-4">
                @auth
                    <a href="{{ route('passenger.index') }}" class="hover:underline">Trips</a>
                    <a href="{{ route('booking.index') }}" class="hover:underline">My Bookings</a>
                    <a href="{{ route('profile.edit') }}" class="hover:underline">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                    <a href="{{ route('register') }}" class="hover:underline">Register</a>
                @endauth
                @auth
                    @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="hover:underline text-yellow-300 font-semibold">Admin Panel</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Sidebar + Main Content -->
    <div class="flex min-h-[90vh]">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r shadow-sm p-4 hidden md:block">
            <div class="text-lg font-semibold mb-6">👤 Passenger Menu</div>
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="{{ route('trips.index') }}"
                       class="flex items-center gap-3 p-2 rounded hover:bg-blue-100 {{ request()->routeIs('trips.index') ? 'bg-blue-200 font-bold' : '' }}">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor"><use href="#map-pin"/></svg>
                        View Trips
                    </a>
                </li>
                <li>
                    <a href="{{ route('booking.index') }}"
                       class="flex items-center gap-3 p-2 rounded hover:bg-blue-100 {{ request()->routeIs('booking.index') ? 'bg-blue-200 font-bold' : '' }}">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor"><use href="#bookmark"/></svg>
                        My Bookings
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 p-2 rounded hover:bg-blue-100 {{ request()->routeIs('profile.edit') ? 'bg-blue-200 font-bold' : '' }}">
                        <svg class="w-5 h-5 text-purple-600" fill="currentColor"><use href="#user-circle"/></svg>
                        Edit Profile
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

    <!-- Heroicon SVG Definitions -->
    <svg style="display: none;">
        <symbol id="map-pin" viewBox="0 0 24 24">
            <path fill-rule="evenodd" d="M12 2.25a7.5 7.5 0 00-7.5 7.5c0 4.14 5.219 9.338 6.97 11.016a1.125 1.125 0 001.56 0c1.75-1.678 6.97-6.876 6.97-11.016a7.5 7.5 0 00-7.5-7.5zm0 10.125a2.625 2.625 0 100-5.25 2.625 2.625 0 000 5.25z" clip-rule="evenodd"/>
        </symbol>
        <symbol id="bookmark" viewBox="0 0 24 24">
            <path fill-rule="evenodd" d="M6.75 3A2.25 2.25 0 004.5 5.25v15.36a.75.75 0 001.13.65L12 17.19l6.37 4.07a.75.75 0 001.13-.65V5.25A2.25 2.25 0 0017.25 3H6.75z" clip-rule="evenodd"/>
        </symbol>
        <symbol id="user-circle" viewBox="0 0 24 24">
            <path fill-rule="evenodd" d="M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5zM8.25 9a3.75 3.75 0 117.5 0 3.75 3.75 0 01-7.5 0zM6 17.443A7.503 7.503 0 0112 15.75c2.083 0 3.977.84 5.25 2.193a8.25 8.25 0 10-11.25 0z" clip-rule="evenodd"/>
        </symbol>
    </svg>

</body>
</html>
