<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome | MTN SACCO Booking System</title>
    <link rel="icon" href="/favicon.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">

    <!-- AOS for animations -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9fafa;
        }

        .hero {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                        url('{{ asset('images/matatu-hero.jpg') }}') center center/cover no-repeat;
            color: white;
            padding: 120px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.8rem;
            font-weight: 700;
        }

        .btn-light {
            font-size: 1.1rem;
            padding: 12px 30px;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .icon-box i {
            font-size: 3rem;
            color: #0d6efd;
        }

        footer {
            background-color: #f1f1f1;
            text-align: center;
            padding: 20px 0;
            font-size: 0.95rem;
        }

        /* Custom Brand Text */
        .navbar-brand span {
            color: #1E3A8A;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: clamp(1rem, 2.5vw, 1.5rem);
            transition: all 0.3s ease;
        }

        .navbar-brand span:hover {
            color: #0d6efd;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
            <img src="{{ asset('images/MTN-Sacco.png') }}" alt="SACCO Logo" height="40" class="me-2">
            <span>MTN SACCO BOOKING</span>
        </a>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero" data-aos="fade-up">
    <div class="container">
        <h1>Safe, Reliable & Convenient</h1>
        <p>Book your Matatu seat anytime, anywhere with ease.</p>
        <a href="{{ url('/trips') }}" class="btn btn-light btn-lg shadow-sm">Start Booking</a>
    </div>
</section>

<!-- Upcoming Trips Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Upcoming Trips</h2>
        <div class="row mt-4">
            @forelse($upcomingTrips as $trip)
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                {{ $trip->route->name ?? $trip->origin . ' → ' . $trip->destination }}
                            </h5>
                            <p class="card-text">
                                <strong>Matatu:</strong> {{ $trip->matatu->plate_number }}<br>
                                <strong>Departure:</strong> {{ \Carbon\Carbon::parse($trip->departure_time)->format('d M Y, h:i A') }}<br>
                                <strong>Seats Available:</strong> {{ $trip->available_seats }}<br>
                                <strong>Price:</strong> KES {{ $trip->price }}
                            </p>
                            <a href="{{ route('booking.create', $trip->id) }}" class="btn btn-primary btn-sm">Book Now</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No upcoming trips available at the moment.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Welcome Section -->
<section class="py-5 text-center" data-aos="fade-up" data-aos-delay="100">
    <div class="container">
        <h2 class="section-title">Welcome to {{ config('app.name', 'Matatu SACCO') }}</h2>
        <p class="lead mx-auto" style="max-width: 700px;">
            Book your trips easily and manage your travel with our user-friendly system. Designed for convenience and speed.
        </p>
    </div>
</section>

<!-- About Section -->
<section class="py-5 bg-white text-center" data-aos="fade-up" data-aos-delay="200">
    <div class="container">
        <h2 class="section-title">About Our SACCO</h2>
        <p class="mx-auto" style="max-width: 700px;">
            We are a registered Matatu SACCO offering a digital seat booking platform for safe, organized, and affordable travel.
        </p>
    </div>
</section>

<!-- Features Section -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Why Choose Us</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4 icon-box" data-aos="zoom-in" data-aos-delay="100">
                <i class="bi bi-check2-circle"></i>
                <h5 class="mt-3 fw-bold">Verified Routes</h5>
                <p class="text-muted">All trips are operated by trusted and approved Matatu SACCOs.</p>
            </div>
            <div class="col-md-4 mb-4 icon-box" data-aos="zoom-in" data-aos-delay="200">
                <i class="bi bi-clock-history"></i>
                <h5 class="mt-3 fw-bold">Real-Time Updates</h5>
                <p class="text-muted">Track departures, delays, and vehicle location in real time.</p>
            </div>
            <div class="col-md-4 mb-4 icon-box" data-aos="zoom-in" data-aos-delay="300">
                <i class="bi bi-phone"></i>
                <h5 class="mt-3 fw-bold">Mobile Friendly</h5>
                <p class="text-muted">Book trips comfortably on your smartphone from anywhere.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <p class="mb-0">&copy; {{ date('Y') }} MTN SACCO. All rights reserved.</p>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init();
</script>

</body>
</html>
