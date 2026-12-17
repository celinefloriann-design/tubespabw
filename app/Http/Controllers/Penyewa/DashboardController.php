<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Menyimpan data properti
    private function properties()
    {
        return [
            [
                'id' => 1,
                'name' => 'Cozy Living House',
                'location' => 'Bandung, West Java',
                'price' => 850000,
                'min_price' => 850000,
                'max_price' => 1350000,
                'type' => 'Putri',
                'available' => true,
                'description' => 'Cozy Living House menawarkan tempat tinggal yang nyaman, bersih, dan aman. Lokasinya strategis untuk mendukung aktivitas sehari-hari.',
            ],
            [
                'id' => 2,
                'name' => 'Modern Stay House',
                'location' => 'Jakarta, Indonesia',
                'price' => 1200000,
                'min_price' => 1200000,
                'max_price' => 1700000,
                'type' => 'Putra',
                'available' => true,
                'description' => 'Modern Stay House memiliki desain modern dengan fasilitas yang mendukung kenyamanan penghuni.',
            ],
            [
                'id' => 3,
                'name' => 'Comfort Residence',
                'location' => 'Bogor, West Java',
                'price' => 950000,
                'min_price' => 950000,
                'max_price' => 1450000,
                'type' => 'Campur',
                'available' => true,
                'description' => 'Comfort Residence menyediakan hunian yang nyaman dengan lingkungan yang tenang.',
            ],
            [
                'id' => 4,
                'name' => 'Green Garden House',
                'location' => 'Depok, West Java',
                'price' => 750000,
                'min_price' => 750000,
                'max_price' => 1250000,
                'type' => 'Putri',
                'available' => true,
                'description' => 'Green Garden House cocok untuk penghuni yang mencari tempat tinggal nyaman dengan suasana asri.',
            ],
            [
                'id' => 5,
                'name' => 'Urban Nest Residence',
                'location' => 'Jakarta Selatan',
                'price' => 1500000,
                'min_price' => 1500000,
                'max_price' => 2000000,
                'type' => 'Putra',
                'available' => true,
                'description' => 'Urban Nest Residence menawarkan hunian praktis dengan fasilitas untuk menunjang kebutuhan sehari-hari.',
            ],
            [
                'id' => 6,
                'name' => 'Harmoni Boarding House',
                'location' => 'Cimahi, West Java',
                'price' => 900000,
                'min_price' => 900000,
                'max_price' => 1400000,
                'type' => 'Campur',
                'available' => true,
                'description' => 'Harmoni Boarding House menyediakan lingkungan tempat tinggal yang nyaman dan mendukung aktivitas penghuni.',
            ],
        ];
    }

    // Menampilkan halaman dashboard
    public function index()
    {
        $properties = $this->properties();

        return view('penyewa.dashboard', compact('properties'));
    }

    // Menampilkan detail properti dan kamar
    public function show($id)
    {
        $property = collect($this->properties())
            ->firstWhere('id', (int) $id);

        abort_unless($property, 404);

        // Mengambil kamar yang memiliki booking aktif
        $bookedRooms = Booking::where('property_name', $property['name'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('room_name')
            ->toArray();

        // Data kamar
        $rooms = [
            [
                'name' => 'Standard Room',
                'price' => $property['price'],
                'size' => '3 x 3 m',
                'facilities' => ['Single Bed', 'Wardrobe', 'Wi-Fi'],
            ],
            [
                'name' => 'Deluxe Room',
                'price' => $property['price'] + 250000,
                'size' => '3 x 4 m',
                'facilities' => ['Queen Bed', 'Wardrobe', 'Wi-Fi', 'AC'],
            ],
            [
                'name' => 'Premium Room',
                'price' => $property['price'] + 500000,
                'size' => '4 x 4 m',
                'facilities' => ['Queen Bed', 'Wardrobe', 'Wi-Fi', 'AC', 'Private Bathroom'],
            ],
        ];

        // Menghitung kisaran harga berdasarkan kamar
        $roomPrices = array_column($rooms, 'price');

        $property['min_price'] = min($roomPrices);
        $property['max_price'] = max($roomPrices);

        // Menentukan status kamar berdasarkan database
        foreach ($rooms as &$room) {
            $room['status'] = in_array($room['name'], $bookedRooms, true)
                ? 'Booked'
                : 'Available';
        }

        unset($room);

        // Mengambil review asli dari database
        $reviews = Review::with('user')
            ->where('property_name', $property['name'])
            ->latest()
            ->get();

        // Menghitung rata-rata rating
        $averageRating = $reviews->avg('rating') ?? 0;

        // Menghitung jumlah review
        $totalReviews = $reviews->count();

        // Mengambil booking selesai milik penyewa yang belum direview
        $reviewableBookings = collect();

        if (Auth::check()) {
            $reviewableBookings = Booking::where('user_id', Auth::id())
                ->where('property_name', $property['name'])
                ->where('status', 'completed')
                ->whereDoesntHave('reviews')
                ->latest()
                ->get();
        }

        return view('penyewa.property-details', compact(
            'property',
            'rooms',
            'reviews',
            'averageRating',
            'totalReviews',
            'reviewableBookings'
        ));
    }
}
