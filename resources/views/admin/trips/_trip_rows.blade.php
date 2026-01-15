@forelse($trips as $trip)
    <tr class="border-b hover:bg-gray-50">
        <td class="px-6 py-4">{{ $trip->id }}</td>
        <td class="px-6 py-4">{{ $trip->origin }}</td>
        <td class="px-6 py-4">{{ $trip->destination }}</td>
        <td class="px-6 py-4">{{ optional($trip->matatu)->plate_number ?? 'N/A' }}</td>
        <td class="px-6 py-4">{{ $trip->available_seats }}</td>
        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($trip->departure_time)->format('d M Y, h:i A') }}</td>
        <td class="px-6 py-4 text-right space-x-2">
            <a href="{{ route('admin.trips.edit', $trip->id) }}" class="text-blue-600 hover:underline">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
            <form action="{{ route('admin.trips.destroy', $trip->id) }}" method="POST" class="inline-block"
                  onsubmit="return confirm('Are you sure you want to delete this trip?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No trips found.</td>
    </tr>
@endforelse
