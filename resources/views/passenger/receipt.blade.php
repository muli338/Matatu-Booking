<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { margin: 40px; }
        .logo {
            width: 120px;
            margin-bottom: 20px;
        }
        .title { font-size: 24px; font-weight: bold; margin-bottom: 20px; }
        .line { margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">

    {{-- Logo --}}
    <img src="{{ public_path('images/MTN-Sacco.png') }}" alt="MTN SACCO Logo" class="logo">

    <div class="title">MTN SACCO Booking Receipt</div>

    <div class="line"><strong>Booking ID:</strong> {{ $booking->id }}</div>
    <div class="line"><strong>Name:</strong> {{ $booking->name }}</div>
    <div class="line"><strong>Matatu:</strong> {{ $booking->trip->matatu->plate_number ?? 'N/A' }}</div>
    <div class="line"><strong>Route:</strong>
      {{ $booking->trip->origin }} → {{ $booking->trip->destination }}
    </div>

    <div class="line"><strong>Departure Time:</strong> 
        {{ \Carbon\Carbon::parse($booking->trip->departure_time)->format('d M Y, h:i A') }}
    </div>
    <div class="line"><strong>Seats Booked:</strong> {{ $booking->seats }}</div>
    <div class="line"><strong>Total Price:</strong> KES {{ number_format($booking->total_price, 2) }}</div>

</div>
</body>
</html>
