<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homify - {{ $property->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50 text-gray-800 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-5xl">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
            <div>
                <h1 class="text-3xl font-bold text-red-700">{{ $property->name }}</h1>
                <p class="text-sm text-gray-600 mt-1">{{ $property->address }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('properties.index') }}" class="bg-white hover:bg-red-100 text-red-700 border border-red-300 px-4 py-2 rounded-lg font-semibold shadow">
                    &larr; Back to Properties
                </a>
                <a href="{{ route('rooms.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold shadow">
                    + Add New Room
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Detail Properti -->
        <div class="bg-white shadow-md rounded-lg p-6 border border-red-100 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <span class="text-gray-500 block">Type</span>
                    <span class="font-semibold text-gray-900">{{ $property->type }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block">Price / Month</span>
                    <span class="font-semibold text-gray-900">Rp {{ number_format($property->price_per_month, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block">Available Rooms</span>
                    <span class="font-semibold text-gray-900">{{ $property->available_rooms }}</span>
                </div>
                <div>
                    <span class="text-gray-500 block">Available From</span>
                    <span class="font-semibold text-gray-900">{{ $property->available_from }}</span>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100 text-sm">
                <span class="text-gray-500 block">Facilities</span>
                <p class="text-gray-800 mt-1">{{ $property->facilities }}</p>
                @if($property->description)
                    <span class="text-gray-500 block mt-3">Description</span>
                    <p class="text-gray-700 mt-1">{{ $property->description }}</p>
                @endif
            </div>
        </div>

        <!-- Listing Kamar -->
        <div class="mb-10">
            <h2 class="text-2xl font-bold text-red-700 mb-4">Rooms in {{ $property->name }} ({{ $property->rooms->count() }})</h2>
            <div class="bg-white shadow-md rounded-lg overflow-hidden border border-red-100">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-red-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Room Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Price / Month</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($property->rooms as $room)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $room->room_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $room->room_type ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Rp {{ number_format($room->price_per_month, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 capitalize">{{ $room->status }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="{{ route('rooms.show', $room->id) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                    <a href="{{ route('rooms.edit', $room->id) }}" class="text-amber-600 hover:text-amber-900">Edit</a>
                                    <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No rooms registered for this property yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tenant Reviews & Owner Replies -->
        <div>
            <div class="mb-4">
                <h2 class="text-2xl font-bold text-red-700">Tenant Reviews & Owner Replies ({{ $property->reviews->count() }})</h2>
                <p class="text-xs text-gray-500 mt-0.5">Sebagai pemilik kos, Anda hanya dapat membalas, mengubah, atau menghapus balasan pada ulasan penyewa.</p>
            </div>

            <div class="space-y-4">
                @forelse($property->reviews as $review)
                    <div class="bg-white shadow-md rounded-lg p-5 border border-red-100">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-gray-900">{{ $review->tenant_name }}</span>
                                    <span class="text-amber-500 font-bold text-sm">
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }} ({{ $review->rating }}/5)
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400">{{ $review->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mt-3 text-sm">{{ $review->comment }}</p>

                        <!-- Bagian Balasan Pemilik Kos -->
                        <div class="mt-4 pl-4 border-l-4 border-red-400 bg-red-50/60 p-4 rounded-r-lg">
                            @if($review->owner_reply)
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <span class="text-xs font-bold uppercase tracking-wide text-red-700">Balasan Pemilik Kos</span>
                                        @if($review->replied_at)
                                            <span class="text-xs text-gray-400 ml-2">{{ $review->replied_at->format('d M Y, H:i') }}</span>
                                        @endif
                                        <p class="text-sm text-gray-800 mt-1">{{ $review->owner_reply }}</p>
                                    </div>
                                    <form action="{{ route('reviews.reply.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Hapus balasan Anda pada review ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold">
                                            Hapus Balasan
                                        </button>
                                    </form>
                                </div>

                                <details class="mt-3">
                                    <summary class="text-xs font-semibold text-amber-700 cursor-pointer hover:underline">Edit Balasan</summary>
                                    <form action="{{ route('reviews.reply.update', $review->id) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('PUT')
                                        <textarea name="owner_reply" rows="2" required class="w-full rounded-lg border-gray-300 border p-2 text-sm focus:outline-none focus:border-red-500">{{ $review->owner_reply }}</textarea>
                                        <button type="submit" class="mt-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg">
                                            Update Balasan
                                        </button>
                                    </form>
                                </details>
                            @else
                                <form action="{{ route('reviews.reply.update', $review->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <label class="block text-xs font-semibold text-red-800 mb-1">Tulis Balasan untuk {{ $review->tenant_name }}</label>
                                    <textarea name="owner_reply" rows="2" required placeholder="Terima kasih sudah ngekos di sini..." class="w-full rounded-lg border-gray-300 border p-2 text-sm focus:outline-none focus:border-red-500"></textarea>
                                    <button type="submit" class="mt-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg shadow">
                                        Kirim Balasan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white shadow-md rounded-lg p-6 text-center text-sm text-gray-500 border border-red-100">
                        Belum ada ulasan dari penyewa untuk properti ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>