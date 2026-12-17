
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Homify</title>

    @vite([
        'resources/css/dashboard.css',
        'resources/css/my-bookings.css',
        'resources/js/app.js'
    ])

    <style>
        .booking-actions button:disabled {
            cursor: not-allowed;
            opacity: 0.5;
        }

        .status-badge.status-paid {
            background: #dcfce7;
            color: #15803d;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-badge.status-waiting {
            background: #fef3c7;
            color: #92400e;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            background: #dc2626;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 17px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            display: block;
        }

        .payment-proof img {
            width: 100%;
            max-width: 280px;
            max-height: 220px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            cursor: pointer;
        }

        .payment-proof p {
            font-size: 13px;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <h2>Homify<span>.</span></h2>
            <p>Find your place to stay</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('penyewa.dashboard') }}" class="menu-item">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('penyewa.riwayat') }}" class="menu-item active">
                <span>▤</span> My Bookings
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="menu-item logout">
                    <span>↪</span> Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            <div>
                <h3>My Bookings</h3>
                <p>Manage your bookings and view your payment history.</p>
            </div>

            @auth
                <a href="{{ route('penyewa.profile') }}" class="user-info">
                    <div class="user-avatar">
                        @if(auth()->user()->photo)
                            <img
                                src="{{ asset('storage/' . auth()->user()->photo) }}"
                                alt="Profile Photo"
                            >
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="user-details">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </div>
                </a>
            @endauth
        </header>

        <!-- PAGE INTRO -->
        <section class="booking-intro">
            <h1>My Bookings</h1>
            <p>Keep track of your boarding house reservations.</p>
        </section>

        <!-- NOTIFICATIONS -->
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- BOOKING LIST -->
        <section class="content-section">

            <div class="section-heading">
                <div>
                    <h2>Booking List</h2>
                    <p>Your current and previous bookings.</p>
                </div>
            </div>

            @forelse($bookings as $booking)

                @php
                    $paid = $booking->payments()
                        ->where('status', 'paid')
                        ->exists();

                    $pendingPayment = $booking->payments()
                        ->where('status', 'pending')
                        ->exists();
                @endphp

                <article class="booking-card">

                    <!-- BOOKING HEADER -->
                    <div class="booking-top">
                        <div>
                            <h3>{{ $booking->property_name }}</h3>
                            <p>{{ $booking->property_location }}</p>
                        </div>

                        @if($booking->status !== 'cancelled' && $paid)

                            <span class="status-badge status-paid">
                                Paid
                            </span>

                        @elseif($booking->status !== 'cancelled' && $pendingPayment)

                            <span class="status-badge status-waiting">
                                Waiting for Confirmation
                            </span>

                        @else

                            <span class="status-badge status-{{ $booking->status }}">
                                {{ ucfirst($booking->status) }}
                            </span>

                        @endif
                    </div>

                    <!-- BOOKING DETAILS -->
                    <div class="booking-details">

                        <div>
                            <span>Room</span>
                            <strong>{{ $booking->room_name }}</strong>
                        </div>

                        <div>
                            <span>Start Date</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                            </strong>
                        </div>

                        <div>
                            <span>Duration</span>
                            <strong>{{ $booking->duration }} Months</strong>
                        </div>

                        <div>
                            <span>Monthly Price</span>
                            <strong>
                                Rp{{ number_format($booking->monthly_price, 0, ',', '.') }}
                            </strong>
                        </div>

                    </div>

                    <!-- TOTAL PRICE -->
                    <div class="booking-total">
                        <span>Total Price</span>
                        <strong>
                            Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                        </strong>
                    </div>

                    <!-- BOOKING ACTIONS -->
                    <div class="booking-actions">

                        @if($booking->status === 'pending' && !$pendingPayment && !$paid)

                            <!-- EDIT BOOKING -->
                            <details class="edit-booking">

                                <summary class="btn-edit">
                                    Edit Booking
                                </summary>

                                <form
                                    action="{{ route('penyewa.booking.update', $booking->id) }}"
                                    method="POST"
                                    class="edit-form"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <h4>Edit Booking Details</h4>

                                    <label for="start_date_{{ $booking->id }}">
                                        Start Date
                                    </label>

                                    <input
                                        type="date"
                                        id="start_date_{{ $booking->id }}"
                                        name="start_date"
                                        value="{{ $booking->start_date }}"
                                        min="{{ date('Y-m-d') }}"
                                        required
                                    >

                                    <label for="duration_{{ $booking->id }}">
                                        Duration
                                    </label>

                                    <select
                                        id="duration_{{ $booking->id }}"
                                        name="duration"
                                        required
                                    >
                                        @for($i = 1; $i <= 12; $i++)
                                            <option
                                                value="{{ $i }}"
                                                {{ $booking->duration == $i ? 'selected' : '' }}
                                            >
                                                {{ $i }} Months
                                            </option>
                                        @endfor
                                    </select>

                                    <button type="submit" class="btn-save">
                                        Save Changes
                                    </button>

                                </form>
                            </details>

                            <!-- CANCEL BOOKING -->
                            <form
                                action="{{ route('penyewa.booking.cancel', $booking->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to cancel this booking?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-cancel">
                                    Cancel Booking
                                </button>
                            </form>

                        @endif

                        <!-- PAYMENT ACTION -->
                        @if($booking->status !== 'cancelled')

                            @if($paid)

                                <span class="payment-status paid">
                                    ✓ Done Payment
                                </span>

                            @elseif($pendingPayment)

                                <span class="payment-status waiting">
                                    Waiting for Confirmation
                                </span>

                            @else

                                @if($booking->status === 'pending')
                                    <a
                                        href="{{ route('penyewa.payment.create', $booking->id) }}"
                                        class="btn-pay-now"
                                    >
                                        Pay Now
                                    </a>
                                @endif

                            @endif

                        @endif

                        <!-- REMOVE CANCELLED BOOKING -->
                        @if($booking->status === 'cancelled')

                            <form
                                action="{{ route('penyewa.booking.hide', $booking->id) }}"
                                method="POST"
                                onsubmit="return confirm('Remove this cancelled booking from your list?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-remove">
                                    Remove from List
                                </button>
                            </form>

                        @endif

                    </div>

                </article>

            @empty

                <div class="empty-state">
                    <h3>No Bookings Yet</h3>

                    <p>
                        Your booking list will appear here once you book a room.
                    </p>

                    <a href="{{ route('penyewa.dashboard') }}" class="btn-browse">
                        Browse Properties
                    </a>
                </div>

            @endforelse

        </section>

        <!-- PAYMENT HISTORY -->
        <section class="content-section payment-section">

            <div class="section-heading">
                <div>
                    <h2>Payment History</h2>
                    <p>Records of your completed payments.</p>
                </div>
            </div>

            @php
                $paymentRecords = $bookings->flatMap(function ($booking) {
                    return $booking->payments
                        ->where('status', 'paid')
                        ->map(function ($payment) use ($booking) {
                            return [
                                'payment' => $payment,
                                'booking' => $booking,
                            ];
                        });
                })->sortByDesc(function ($record) {
                    return $record['payment']->created_at;
                });
            @endphp

            @forelse($paymentRecords as $record)

                @php
                    $payment = $record['payment'];
                    $booking = $record['booking'];
                @endphp

                <article class="booking-card payment-history-card">

                    <div class="booking-top">
                        <div>
                            <h3>{{ $booking->property_name }}</h3>
                            <p>{{ $booking->property_location }}</p>
                        </div>

                        <span class="payment-status paid">
                            ✓ Paid
                        </span>
                    </div>

                    <!-- PAYMENT DETAILS -->
                    <div class="booking-details">

                        <div>
                            <span>Room</span>
                            <strong>{{ $booking->room_name }}</strong>
                        </div>

                        <div>
                            <span>Payment Date</span>
                            <strong>
                                {{ $payment->paid_at
                                    ? $payment->paid_at->format('d M Y, H:i')
                                    : $payment->created_at->format('d M Y, H:i') }}
                            </strong>
                        </div>

                        <div>
                            <span>Payment Method</span>
                            <strong>Bank Transfer</strong>
                        </div>

                        <div>
                            <span>Payment Status</span>
                            <strong>Paid</strong>
                        </div>

                    </div>

                    <!-- TOTAL PAID -->
                    <div class="booking-total">
                        <span>Total Paid</span>
                        <strong>
                            Rp{{ number_format($payment->amount, 0, ',', '.') }}
                        </strong>
                    </div>

                    <!-- PAYMENT PROOF -->
                    @if($payment->proof)

                        <div class="payment-proof" style="margin-top: 20px;">

                            <h4 style="margin-bottom: 12px;">
                                Transfer Proof
                            </h4>

                            <a
                                href="{{ asset('storage/' . $payment->proof) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <img
                                    src="{{ asset('storage/' . $payment->proof) }}"
                                    alt="Payment Proof"
                                >
                            </a>

                            <p>
                                Click the image to view the full proof.
                            </p>

                        </div>

                    @endif

                </article>

            @empty

                <div class="empty-state payment-empty">
                    <h3>No Payment Records Yet</h3>
                    <p>Your successful payment transactions will appear here.</p>
                </div>

            @endforelse

        </section>

    </main>
</div>

</body>
</html>
