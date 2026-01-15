<!DOCTYPE html>
<html lang="en" class="bg-gray-100 text-gray-800">
<head>
    <meta charset="UTF-8">
    <title>Passenger Panel - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white dark:bg-gray-900 dark:text-gray-200 transition-colors">

    <!-- Mobile Topbar -->
    <header class="md:hidden flex justify-between items-center p-4 bg-white dark:bg-gray-800 shadow">
        <div class="text-lg font-bold text-blue-700 dark:text-blue-400">Passenger Panel</div>
        <div class="flex items-center gap-3">
            <button id="themeToggle" class="text-xl">🌓</button>
            <button id="menuToggle" class="text-2xl text-blue-700 dark:text-blue-300">☰</button>
        </div>
    </header>

    <!-- Layout Container -->
    <div class="flex flex-1 flex-col md:flex-row">

        <!-- Sidebar (Desktop & Mobile Toggleable) -->
        <aside id="sidebar" class="w-full md:w-64 bg-white dark:bg-gray-800 shadow hidden md:block transition-all">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 text-xl font-bold text-blue-700 dark:text-blue-400 hidden md:block">
                Passenger Panel
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('booking.trips') }}" class="nav-link {{ request()->routeIs('booking.trips') ? 'active' : '' }}">Trips</a>
                <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-4 md:p-6 overflow-x-hidden">
            @yield('content')
        </main>
    </div>

    <!-- Bottom Navigation (Mobile Only) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 shadow flex justify-around text-sm text-gray-600 dark:text-gray-300 z-10">
        <a href="{{ route('booking.trips') }}" class="bottom-nav-link {{ request()->routeIs('booking.trips') ? 'active' : '' }}">Trips</a>
        <a href="{{ url('/') }}" class="bottom-nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
        <a href="#" class="bottom-nav-link">Profile</a>
        <a href="#" class="bottom-nav-link">🔆</a>
    </nav>

    <!-- Custom Styles -->
    <style>
        .nav-link {
            display: block;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            color: inherit;
            transition: background 0.2s, font-weight 0.2s;
        }

        .nav-link:hover {
            background-color: #f3f4f6;
        }

        .nav-link.active {
            background-color: #e0f2fe;
            font-weight: bold;
        }

        .bottom-nav-link {
            flex: 1;
            text-align: center;
            padding: 0.75rem 0;
            font-weight: 500;
            transition: background 0.2s, font-weight 0.2s;
        }

        .bottom-nav-link.active {
            background-color: #e0f2fe;
            font-weight: bold;
        }
    </style>

    <!-- JS for Theme & Sidebar Toggle -->
    <script>
        // Toggle sidebar
        document.getElementById('menuToggle')?.addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hidden');
        });

        // Toggle dark mode
        document.getElementById('themeToggle')?.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
        });
    </script>

</body>
</html>
