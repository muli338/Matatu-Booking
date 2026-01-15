<table>
    <thead>
        <tr>
            <th>Group ({{ ucfirst($groupType) }})</th>
            <th>Route (Origin - Destination)</th>
            <th>Bookings Count</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($groupedBookings as $date => $bookings)
            @php
                $routes = $bookings->groupBy(fn($b) => $b->trip->origin . ' - ' . $b->trip->destination);
            @endphp
            @foreach ($routes as $route => $group)
                <tr>
                    <td>{{ $date }}</td>
                    <td>{{ $route }}</td>
                    <td>{{ $group->count() }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
