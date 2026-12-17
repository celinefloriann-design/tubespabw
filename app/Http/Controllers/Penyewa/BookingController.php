<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Menampilkan form booking baru
    public function create(Request $request)
    {
        $data = $request->validate([
            'property_name' => 'required|string|max:255',
            'property_location' => 'required|string|max:255',
            'room_name' => 'required|string|max:255',
            'monthly_price' => 'required|numeric|min:1',
        ]);

        return view('penyewa.booking', compact('data'));
    }

    // Menyimpan booking baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_name' => 'required|string|max:255',
            'property_location' => 'required|string|max:255',
            'room_name' => 'required|string|max:255',
            'monthly_price' => 'required|numeric|min:1',
            'start_date' => 'required|date|after_or_equal:today',
            'duration' => 'required|integer|min:1|max:12',
        ]);

        $totalPrice = $validated['monthly_price'] * $validated['duration'];

        Booking::create([
            'user_id' => Auth::id(),
            'property_name' => $validated['property_name'],
            'property_location' => $validated['property_location'],
            'room_name' => $validated['room_name'],
            'monthly_price' => $validated['monthly_price'],
            'start_date' => $validated['start_date'],
            'duration' => $validated['duration'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('penyewa.riwayat')
            ->with('success', 'Your booking has been created successfully!');
    }

    // Menampilkan daftar booking
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->where('is_hidden', false)
            ->latest()
            ->get();

        return view('penyewa.my-bookings', compact('bookings'));
    }

    // Mengubah booking
    public function update(Request $request, $id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'This booking cannot be edited.');
        }

        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'duration' => 'required|integer|min:1|max:12',
        ]);

        $booking->start_date = $validated['start_date'];
        $booking->duration = $validated['duration'];
        $booking->total_price = $booking->monthly_price * $validated['duration'];
        $booking->save();

        return redirect()
            ->route('penyewa.riwayat')
            ->with('success', 'Your booking has been updated successfully!');
    }

    // Membatalkan booking
    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->status = 'cancelled';
        $booking->save();

        return back()->with(
            'success',
            'Your booking has been cancelled successfully. You can remove it from your list.'
        );
    }

    // Menyembunyikan booking yang sudah dibatalkan
    public function hide($id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->where('status', 'cancelled')
            ->findOrFail($id);

        $booking->is_hidden = true;
        $booking->save();

        return redirect()
            ->route('penyewa.riwayat')
            ->with('success', 'The cancelled booking has been removed from your list.');
    }
}
