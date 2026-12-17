<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homify - Edit Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FAF5EE] text-[#1F2937] min-h-screen py-10">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-[#F3ECE1] rounded-2xl shadow-lg p-8 border border-gray-200">
            <div class="flex justify-between items-center mb-6 border-b border-gray-300 pb-4">
                <h1 class="text-2xl font-bold text-[#991B1B]">Edit Property Listing</h1>
                <a href="{{ route('properties.index') }}" class="text-sm font-medium text-gray-600 hover:text-[#B91C1C]">← Back to Dashboard</a>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-semibold mb-1">Property Name</label>
                    <input type="text" name="name" value="{{ old('name', $property->name) }}" required class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Boarding Type</label>
                        <select name="type" required class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">
                            <option value="Male" {{ $property->type == 'Male' ? 'selected' : '' }}>Male (Putra)</option>
                            <option value="Female" {{ $property->type == 'Female' ? 'selected' : '' }}>Female (Putri)</option>
                            <option value="Mixed" {{ $property->type == 'Mixed' ? 'selected' : '' }}>Mixed (Campur)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Price per Month (IDR)</label>
                        <input type="number" name="price_per_month" value="{{ old('price_per_month', $property->price_per_month) }}" required class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Available Rooms</label>
                        <input type="number" name="available_rooms" value="{{ old('available_rooms', $property->available_rooms) }}" required class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Available From Date</label>
                        <input type="date" name="available_from" value="{{ old('available_from', $property->available_from) }}" required class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Address / Location Details</label>
                    <textarea name="address" rows="2" required class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">{{ old('address', $property->address) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Facilities (Comma Separated)</label>
                    <input type="text" name="facilities" value="{{ old('facilities', $property->facilities) }}" required class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">Description & Rules</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#B91C1C]">{{ old('description', $property->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-1">New Property Image (Optional)</label>
                    @if($property->image)
                        <p class="text-xs text-gray-500 mb-1">Current: {{ basename($property->image) }}</p>
                    @endif
                    <input type="file" name="image" class="w-full px-4 py-2 rounded-lg bg-white border border-gray-300 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#B91C1C] file:text-white hover:file:bg-[#991B1B]">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-[#B91C1C] text-white font-bold py-3 rounded-lg shadow hover:bg-[#991B1B] transition">Update Property Listing</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>