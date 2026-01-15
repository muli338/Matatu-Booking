<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Route</th>
            <th>Seats</th>
            <th>Matatu</th>
            <th>Status</th>
            <th>Booked At</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->name }}</td>
                <td>{{ $booking->trip->origin }} → {{ $booking->trip->destination }}</td>
                <td>{{ $booking->seats_booked }}</td>
                <td>{{ $booking->trip->matatu->plate_number ?? 'N/A' }}</td>
                <td>{{ $booking->status }}</td>
                <td>{{ $booking->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
