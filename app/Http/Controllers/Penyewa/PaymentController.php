<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Menampilkan halaman pembayaran
    public function create($id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($booking->status === 'cancelled') {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'Cancelled bookings cannot be paid.');
        }

        $paid = Payment::where('booking_id', $booking->id)
            ->where('user_id', Auth::id())
            ->where('status', 'paid')
            ->exists();

        if ($paid) {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'This booking has already been paid.');
        }

        $pending = Payment::where('booking_id', $booking->id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->exists();

        if ($pending) {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'Your payment is waiting for confirmation.');
        }

        return view('penyewa.payment', compact('booking'));
    }

    // Menyimpan bukti pembayaran
    public function store(Request $request, $id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($booking->status === 'cancelled') {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'Cancelled bookings cannot be paid.');
        }

        $existingPayment = Payment::where('booking_id', $booking->id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'paid'])
            ->exists();

        if ($existingPayment) {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'A payment has already been submitted for this booking.');
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:bank_transfer,e_wallet,qris',
            'proof' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'The selected payment method is invalid.',
            'proof.required' => 'Please upload your payment proof.',
            'proof.image' => 'The uploaded file must be an image.',
            'proof.mimes' => 'The payment proof must be in JPG, JPEG, or PNG format.',
            'proof.max' => 'The payment proof must not exceed 2 MB.',
        ]);

        $proofPath = $request->file('proof')
            ->store('payments', 'public');

        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'amount' => $booking->total_price,
            'payment_method' => $validated['payment_method'],
            'proof' => $proofPath,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        return redirect()->route('penyewa.riwayat')
            ->with('success', 'Payment proof submitted successfully! Waiting for confirmation.');
    }

    // Konfirmasi pembayaran untuk kebutuhan demo
    public function confirmDemo($id)
    {
        $booking = Booking::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($booking->status !== 'pending') {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'This booking cannot be confirmed.');
        }

        $payment = Payment::where('booking_id', $booking->id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$payment) {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'No pending payment was found.');
        }

        $alreadyPaid = Payment::where('booking_id', $booking->id)
            ->where('user_id', Auth::id())
            ->where('status', 'paid')
            ->exists();

        if ($alreadyPaid) {
            return redirect()->route('penyewa.riwayat')
                ->with('error', 'This booking already has a paid payment.');
        }

        DB::transaction(function () use ($booking, $payment) {
            $payment->status = 'paid';
            $payment->paid_at = now();
            $payment->save();

            $booking->status = 'confirmed';
            $booking->save();
        });

        return redirect()->route('penyewa.riwayat')
            ->with('success', 'Demo successful! Payment confirmed and booking is now confirmed.');
    }
}
