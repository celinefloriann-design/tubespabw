<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('property')->latest()->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $properties = Property::all();

        return view('rooms.create', compact('properties'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_number' => ['required', 'string', 'max:50'],
            'room_type' => ['nullable', 'string', 'max:100'],
            'price_per_month' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string'],
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        $room->load('property');

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $properties = Property::all();

        return view('rooms.edit', compact('room', 'properties'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_number' => ['required', 'string', 'max:50'],
            'room_type' => ['nullable', 'string', 'max:100'],
            'price_per_month' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string'],
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}