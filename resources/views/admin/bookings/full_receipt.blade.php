<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Full Booking Receipt</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        .logo {
            text-align: center;
            margin-bottom: 10px;
        }
        .logo img {
            width: 120px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        tfoot td {
            font-weight: bold;
            text-align: right;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    <!-- Logo Section -->
    <div class="logo">
        <img src="{{ public_path('images/Mtn-Sacco.png') }}" alt="MTN SACCO Logo">
    </div>

    <h2>Full Booking Receipt</h2>

    <div class="section">
        <strong>Matatu Plate:</strong> {{ $trip->matatu->plate_number }}<br>
        <strong>Route:</strong> {{ $trip->origin }} → {{ $trip->destination }}<br>
        <strong>Departure Time:</strong> {{ \Carbon\Carbon::parse($trip->departure_time)->format('d M Y, h:i A') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Passenger</th>
                <th>Phone</th>
                <th>Pickup Station</th>
                <th>Seats</th>
                <th>Total Price</th>
            </tr>
        </thead>
        <tbody>
            @php $subtotal = 0; @endphp
            @foreach($bookings as $index => $booking)
                @php $price = $booking->seats * $trip->price; $subtotal += $price; @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $booking->name ?? 'N/A' }}</td>
                    <td>{{ $booking->phone ?? 'N/A' }}</td>
                    <td>{{ $booking->pickup_station ?? 'N/A' }}</td>
                    <td>{{ $booking->seats }}</td>
                    <td>KES {{ number_format($price) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">Subtotal</td>
                <td>KES {{ number_format($subtotal) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
