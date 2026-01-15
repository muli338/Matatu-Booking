<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Matatu Booking</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .wrapper {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .sidebar {
            width: 240px;
            background-color: #0d6efd;
            color: white;
            flex-shrink: 0;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar a:hover {
            background-color: #0b5ed7;
        }

        .main-content {
            flex-grow: 1;
            padding: 2rem;
            background-color: #f8f9fa;
            overflow-y: auto;
        }

        .profile-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
        }

        .admin-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 1rem 0;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                height: 100vh;
                z-index: 1050;
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                padding: 1rem;
            }

            .toggle-btn {
                display: inline-block;
                margin-bottom: 1rem;
                background-color: #0d6efd;
                color: white;
                border: none;
                padding: 10px 15px;
                border-radius: 5px;
            }

            .overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1040;
                display: none;
            }

            .overlay.active {
                display: block;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            @php
                $photo = Auth::user()->profile_photo_path 
                    ? asset('storage/' . Auth::user()->profile_photo)
                    : asset('images/default-avatar.png');
            @endphp

            <div class="admin-header">
                <img src="{{ $photo }}" class="profile-img shadow" alt="Admin Photo">
                <h4 class="mb-0 text-white">Admin</h4>
            </div>

            <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="{{ route('admin.trips.index') }}"><i class="bi bi-geo-alt-fill me-2"></i> Trips</a>
            <a href="{{ route('admin.matatus.index') }}"><i class="bi bi-truck-front-fill me-2"></i> Matatus</a>
            <a href="{{ route('admin.bookings.index') }}"><i class="bi bi-calendar-check-fill me-2"></i> Bookings</a>
            <a href="{{ route('admin.admins.index') }}"><i class="bi bi-shield-lock me-2"></i> Admins</a>
            <a href="{{ route('admin.profile') }}"><i class="bi bi-person-circle me-2"></i> Admin Profile</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-link text-white w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </div>

        <!-- Overlay for mobile -->
        <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Mobile Toggle -->
            <button class="toggle-btn d-md-none" onclick="toggleSidebar()">
                <i class="bi bi-list"></i> Menu
            </button>

            @yield('content')
        </div>
    </div>

    @stack('scripts')
    @yield('scripts')

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
    </script>
</body>
</html>
