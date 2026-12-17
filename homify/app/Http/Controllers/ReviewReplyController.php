<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewReplyController extends Controller
{
    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'owner_reply' => 'required|string|max:1000',
        ]);

        $review->update([
            'owner_reply' => $validated['owner_reply'],
            'replied_at' => now(),
        ]);

        return redirect()
            ->route('properties.show', $review->property_id)
            ->with('success', 'Balasan review berhasil disimpan.');
    }

    public function destroy(Review $review)
    {
        $review->update([
            'owner_reply' => null,
            'replied_at' => null,
        ]);

        return redirect()
            ->route('properties.show', $review->property_id)
            ->with('success', 'Balasan review berhasil dihapus.');
    }
}