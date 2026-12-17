<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Menyimpan review dari penyewa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|integer|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        // Memastikan booking milik pengguna yang sedang login
        $booking = Booking::where('user_id', Auth::id())
            ->findOrFail($validated['booking_id']);

        // Review hanya boleh diberikan setelah booking selesai
        if ($booking->status !== 'completed') {
            return back()->with('error', 'You can only review completed bookings.');
        }

        // Memastikan satu booking hanya memiliki satu review
        if ($booking->reviews()->exists()) {
            return back()->with('error', 'You have already reviewed this booking.');
        }

        // Menyimpan review ke database
        $booking->reviews()->create([
            'user_id' => Auth::id(),
            'property_name' => $booking->property_name,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
        ]);

        return back()->with('success', 'Your review has been submitted successfully!');
    }
}
