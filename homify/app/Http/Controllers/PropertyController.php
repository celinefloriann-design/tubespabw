<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::latest()->paginate(9);
        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Male,Female,Mixed',
            'price_per_month' => 'required|numeric|min:0',
            'available_rooms' => 'required|integer|min:0',
            'available_from' => 'required|date',
            'address' => 'required|string',
            'facilities' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('properties', 'public');
        }

        Property::create($validated);

        return redirect()->route('properties.index')->with('success', 'Boarding house property added successfully!');
    }

    public function show(Property $property)
    {
        $property->load([
            'rooms' => fn ($q) => $q->latest(),
            'reviews' => fn ($q) => $q->latest(),
        ]);

        return view('properties.show', compact('property'));
    }

 public function edit($id)
    {
        $property = Property::findOrFail($id);
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Male,Female,Mixed',
            'price_per_month' => 'required|numeric|min:0',
            'available_rooms' => 'required|integer|min:0',
            'available_from' => 'required|date',
            'address' => 'required|string',
            'facilities' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($property->image) {
                Storage::disk('public')->delete($property->image);
            }
            $validated['image'] = $request->file('image')->store('properties', 'public');
        }

        $property->update($validated);

        return redirect()->route('properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        if ($property->image) {
            Storage::disk('public')->delete($property->image);
        }
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Boarding house property deleted successfully!');
    }
}