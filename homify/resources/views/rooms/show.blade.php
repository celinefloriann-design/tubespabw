<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homify - Room Detail</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50 text-gray-800 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-red-700">Room Detail</h1>
            <a href="{{ route('rooms.index') }}" class="text-red-600 hover:text-red-800 font-medium">&larr; Back to Rooms</a>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6 border border-red-100 space-y-4">
            <div>
                <span class="text-xs font-medium text-red-800 uppercase tracking-wider">Property</span>
                <p class="text-lg font-semibold text-gray-900">{{ $room->property->name ?? '-' }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <span class="text-xs font-medium text-red-800 uppercase tracking-wider">Room Number</span>
                    <p class="text-gray-800">{{ $room->room_number }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-red-800 uppercase tracking-wider">Room Type</span>
                    <p class="text-gray-800">{{ $room->room_type ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-red-800 uppercase tracking-wider">Price / Month</span>
                    <p class="text-gray-800">Rp {{ number_format($room->price_per_month, 0, ',', '.') }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-red-800 uppercase tracking-wider">Status</span>
                    <p class="text-gray-800 capitalize">{{ $room->status }}</p>
                </div>
            </div>

            <div>
                <span class="text-xs font-medium text-red-800 uppercase tracking-wider">Description</span>
                <p class="text-gray-700 mt-1">{{ $room->description ?? '-' }}</p>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                <a href="{{ route('rooms.edit', $room->id) }}" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg font-semibold shadow">Edit</a>
                <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold shadow">Delete</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>