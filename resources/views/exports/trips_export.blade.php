<table>
    <thead>
        <tr>
            <th>Trip ID</th>
            <th>Origin</th>
            <th>Destination</th>
            <th>Matatu Plate</th>
            <th>Available Seats</th>
            <th>Total Seats</th>
            <th>Price</th>
            <th>Status</th>
            <th>Departure Time</th>
        </tr>
    </thead>
    <tbody>
        @foreach($trips as $trip)
            <tr>
                <td>{{ $trip->id }}</td>
                <td>{{ $trip->origin }}</td>
                <td>{{ $trip->destination }}</td>
                <td>{{ $trip->matatu->plate_number ?? 'N/A' }}</td>
                <td>{{ $trip->available_seats }}</td>
                <td>{{ $trip->total_seats }}</td>
                <td>{{ $trip->price }}</td>
                <td>{{ $trip->status }}</td>
                <td>{{ $trip->departure_time->format('d-m-Y H:i') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
