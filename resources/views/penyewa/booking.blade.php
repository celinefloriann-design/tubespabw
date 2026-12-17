
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking | Homify</title>
    @vite(['resources/css/booking.css', 'resources/js/app.js'])
</head>
<body>

<div class="booking-container">

    <header class="booking-header">
        <a href="{{ route('penyewa.dashboard') }}" class="back-link">
            &larr; Back to Dashboard
        </a>
        <h1>Complete Your Booking</h1>
        <p>Just a few more steps to find your new home.</p>
    </header>

    <div class="booking-content">

        <section class="booking-card">
            <h2>Booking Information</h2>
            <p class="section-description">Check your selected property and room.</p>

            <div class="property-info">
                <div class="info-item">
                    <span>Property Name</span>
                    <strong>{{ $data['property_name'] }}</strong>
                </div>

                <div class="info-item">
                    <span>Location</span>
                    <strong>{{ $data['property_location'] }}</strong>
                </div>

                <div class="info-item">
                    <span>Selected Room</span>
                    <strong>{{ $data['room_name'] }}</strong>
                </div>

                <div class="info-item">
                    <span>Monthly Price</span>
                    <strong>
                        Rp{{ number_format($data['monthly_price'], 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            <form action="{{ route('penyewa.booking.store') }}" method="POST">
                @csrf

                <input type="hidden" name="property_name"
                    value="{{ $data['property_name'] }}">

                <input type="hidden" name="property_location"
                    value="{{ $data['property_location'] }}">

                <input type="hidden" name="room_name"
                    value="{{ $data['room_name'] }}">

                <input type="hidden" name="monthly_price"
                    id="monthlyPrice"
                    value="{{ $data['monthly_price'] }}">

                <div class="form-group">
                    <label for="start_date">Starting Date</label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('start_date') }}"
                        required
                    >
                    @error('start_date')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="duration">Rental Duration</label>
                    <select name="duration" id="duration" required>
                        <option value="">Choose rental duration</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}"
                                {{ old('duration') == $i ? 'selected' : '' }}>
                                {{ $i }} Month{{ $i > 1 ? 's' : '' }}
                            </option>
                        @endfor
                    </select>
                    @error('duration')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="total-section">
                    <span>Estimated Total</span>
                    <strong id="totalPrice">Rp0</strong>
                    <small>Monthly price × rental duration</small>
                </div>

                <button type="submit" class="btn-booking">
                    Confirm Booking
                </button>

                <a href="{{ url()->previous() }}" class="cancel-link">
                    Cancel
                </a>
            </form>
        </section>

        <aside class="booking-note">
            <div class="note-icon">i</div>
            <h3>Before You Book</h3>
            <p>
                Please make sure the property, room, and rental duration
                are correct before confirming your booking.
            </p>
            <p>
                Your booking will be saved with the status
                <strong>Pending</strong> until it is processed.
            </p>
        </aside>

    </div>
</div>

<script>
    const monthlyPrice = Number(document.getElementById('monthlyPrice').value);
    const durationInput = document.getElementById('duration');
    const totalPrice = document.getElementById('totalPrice');

    function updateTotal() {
        const duration = Number(durationInput.value);
        const total = monthlyPrice * duration;

        totalPrice.textContent = 'Rp' + total.toLocaleString('id-ID');
    }

    durationInput.addEventListener('change', updateTotal);

    updateTotal();
</script>

</body>
</html>
