<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900 font-sans antialiased text-gray-900">

    <div class="min-h-screen flex flex-col items-center justify-center">
        <!-- Custom Sacco Logo -->
        <div class="mb-6">
            <img src="{{ asset('images/sacco-logo.jpg') }}" alt="Sacco Logo" class="w-28 h-auto rounded-full shadow">
        </div>

        <!-- Main content -->
        <div class="w-full max-w-md bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            @yield('content')
        </div>
    </div>

</body>
</html>
