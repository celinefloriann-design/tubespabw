
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $property['name'] }} | Homify</title>

    @vite(['resources/css/property-details.css', 'resources/js/app.js'])
</head>
<body>

<div class="details-container">

    <!-- HEADER -->
    <header class="details-header">
        <a href="{{ route('penyewa.dashboard') }}" class="brand">
            <span class="back-arrow">←</span>
            Homify<span>.</span>
        </a>
    </header>

    <main class="details-content">

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="{{ route('penyewa.dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Property Details</span>
        </div>

        <!-- PROPERTY INFORMATION -->
        <section class="property-section">

            <div class="property-image">
                <span class="image-placeholder">Homify.</span>
                <span class="property-type">{{ $property['type'] }}</span>
            </div>

            <div class="property-information">

                <span class="availability">
                    {{ $property['available'] ? 'Available' : 'Not Available' }}
                </span>

                <h1>{{ $property['name'] }}</h1>

                <p class="property-location">
                    <span>⌖</span>
                    {{ $property['location'] }}
                </p>

                <div class="property-price">
                    <strong>
                        Rp {{ number_format($property['min_price'], 0, ',', '.') }}
                        – Rp {{ number_format($property['max_price'], 0, ',', '.') }}
                    </strong>
                    <span>/ month</span>
                </div>

                <div class="information-divider"></div>

                <div class="information-row">
                    <span>Property Type</span>
                    <strong>{{ $property['type'] }}</strong>
                </div>

                <div class="information-row">
                    <span>Available Rooms</span>
                    <strong>
                        {{ count(array_filter($rooms, fn($room) => $room['status'] === 'Available')) }} Rooms
                    </strong>
                </div>

            </div>
        </section>

        <!-- DESCRIPTION -->
        <section class="content-card">
            <div class="section-heading">
                <div>
                    <h2>About This Property</h2>
                    <p>Get to know more about this boarding house.</p>
                </div>
            </div>

            <p class="description">
                {{ $property['description'] }}
            </p>
        </section>

        <!-- ROOMS -->
        <section class="content-card">

            <div class="section-heading">
                <div>
                    <h2>Rooms</h2>
                    <p>Check room availability and choose your preferred room.</p>
                </div>

                <span class="room-count">
                    {{ count(array_filter($rooms, fn($room) => $room['status'] === 'Available')) }} Available
                </span>
            </div>

            <div class="room-grid">

                @foreach($rooms as $room)
                    <article class="room-card">

                        <div class="room-image">
                            <span>Room</span>

                            <span class="room-status {{ strtolower($room['status']) }}">
                                {{ $room['status'] }}
                            </span>
                        </div>

                        <div class="room-information">

                            <h3>{{ $room['name'] }}</h3>

                            <p class="room-size">
                                <span>▦</span>
                                {{ $room['size'] }}
                            </p>

                            <div class="room-facilities">
                                @foreach($room['facilities'] as $facility)
                                    <span>{{ $facility }}</span>
                                @endforeach
                            </div>

                            <div class="room-bottom">
                                <div class="room-price">
                                    <strong>
                                        Rp {{ number_format($room['price'], 0, ',', '.') }}
                                    </strong>
                                    <small>/ month</small>
                                </div>

                                @if($room['status'] === 'Available')
                                    <a href="{{ route('penyewa.booking.create', [
                                        'property_name' => $property['name'],
                                        'property_location' => $property['location'],
                                        'room_name' => $room['name'],
                                        'monthly_price' => $room['price']
                                    ]) }}" class="select-button">
                                        Select Room
                                    </a>
                                @else
                                    <button class="select-button disabled" disabled>
                                        Booked
                                    </button>
                                @endif
                            </div>

                        </div>
                    </article>
                @endforeach

            </div>
        </section>

        <!-- HONEST REVIEWS -->
        <section class="content-card">

            <div class="section-heading">
                <div>
                    <h2>Honest Reviews</h2>
                    <p>See what previous residents say about this place.</p>
                </div>
            </div>

            <!-- REVIEW SUMMARY -->
            <div class="review-summary">

                <div class="rating-number">
                    <strong>{{ number_format($averageRating, 1) }}</strong>

                    <div class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= round($averageRating) ? '★' : '☆' }}
                        @endfor
                    </div>

                    <small>
                        {{ $totalReviews }} {{ Str::plural('Review', $totalReviews) }}
                    </small>
                </div>

                <div class="rating-description">
                    <h3>Resident Experiences</h3>
                    <p>
                        Read feedback and experiences shared by residents.
                    </p>
                </div>

            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="review-message success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if(session('error'))
                <div class="review-message error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="review-message error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- WRITE A REVIEW -->
            @auth
                @if($reviewableBookings->isNotEmpty())

                    <div class="write-review">
                        <h3>Write a Review</h3>
                        <p>Share your experience after completing your stay.</p>

                        @foreach($reviewableBookings as $booking)

                            <form
                                action="{{ route('penyewa.review.store') }}"
                                method="POST"
                                class="review-form"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="booking_id"
                                    value="{{ $booking->id }}"
                                >

                                <div class="review-booking-info">
                                    <strong>{{ $booking->room_name }}</strong>
                                    <small>
                                        {{ $booking->property_name }}
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="rating-{{ $booking->id }}">
                                        Your Rating
                                    </label>

                                    <select
                                        name="rating"
                                        id="rating-{{ $booking->id }}"
                                        required
                                    >
                                        <option value="">Select Rating</option>
                                        <option value="5" {{ old('booking_id') == $booking->id && old('rating') == '5' ? 'selected' : '' }}>5 - Excellent</option>
                                        <option value="4" {{ old('booking_id') == $booking->id && old('rating') == '4' ? 'selected' : '' }}>4 - Very Good</option>
                                        <option value="3" {{ old('booking_id') == $booking->id && old('rating') == '3' ? 'selected' : '' }}>3 - Good</option>
                                        <option value="2" {{ old('booking_id') == $booking->id && old('rating') == '2' ? 'selected' : '' }}>2 - Fair</option>
                                        <option value="1" {{ old('booking_id') == $booking->id && old('rating') == '1' ? 'selected' : '' }}>1 - Poor</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="review-{{ $booking->id }}">
                                        Your Experience
                                    </label>

                                    <textarea
                                        name="review"
                                        id="review-{{ $booking->id }}"
                                        rows="4"
                                        maxlength="1000"
                                        placeholder="Tell us about your experience..."
                                        required
                                    >{{ old('booking_id') == $booking->id ? old('review') : '' }}</textarea>
                                </div>

                                <button type="submit" class="submit-review-button">
                                    Submit Review
                                </button>

                            </form>

                        @endforeach
                    </div>

                @endif
            @endauth

            <!-- REVIEW LIST -->
            <div class="review-list">

                @forelse($reviews as $review)

                    <article class="review-item">

                        <div class="review-avatar">
                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                        </div>

                        <div class="review-content">

                            <div class="review-top">
                                <div>
                                    <h3>
                                        {{ $review->user->name ?? 'Anonymous' }}
                                    </h3>

                                    <small>
                                        {{ $review->created_at->format('F Y') }}
                                    </small>
                                </div>

                                <div class="review-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        {{ $i <= $review->rating ? '★' : '☆' }}
                                    @endfor
                                </div>
                            </div>

                            <p>{{ $review->review }}</p>

                        </div>

                    </article>

                @empty

                    <div class="empty-reviews">
                        <h3>No Reviews Yet</h3>
                        <p>Be the first to share your experience at this property.</p>
                    </div>

                @endforelse

            </div>

        </section>

    </main>

</div>

</body>
</html>
