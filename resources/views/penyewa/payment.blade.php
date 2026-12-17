
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | Homify</title>

    @vite([
        'resources/css/dashboard.css',
        'resources/css/payment.css',
        'resources/js/app.js'
    ])

    <style>
        .payment-method-group {
            margin-bottom: 24px;
        }

        .payment-method-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .payment-method-group select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
        }

        .method-information {
            margin: 18px 0 24px;
            padding: 18px;
            border-radius: 10px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .method-information h3 {
            margin-bottom: 15px;
            font-size: 16px;
            text-align: left;
        }

        .method-description {
            font-size: 14px;
            line-height: 1.6;
            color: #6b7280;
            text-align: left;
        }

        .payment-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
        }

        .payment-detail-row:last-child {
            margin-bottom: 0;
        }

        .payment-detail-label {
            color: #6b7280;
        }

        .payment-detail-value {
            color: #1f2937;
            font-weight: 600;
            text-align: right;
        }

        .payment-value-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .copy-account-btn {
            padding: 5px 10px;
            border: 1px solid #dc2626;
            border-radius: 6px;
            background: #fff;
            color: #dc2626;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .copy-account-btn:hover {
            background: #fef2f2;
        }

        .wallet-detail {
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .wallet-detail:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .wallet-detail h4 {
            margin: 0 0 12px;
            color: #1f2937;
            font-size: 14px;
        }

        .qris-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 10px;
        }

        .qris-image {
            width: 210px;
            max-width: 100%;
            padding: 10px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .qris-image svg {
            display: block;
            width: 100%;
        }

        .qris-caption {
            font-size: 13px;
            color: #6b7280;
            text-align: center;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            background: #dc2626;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            overflow: hidden;
            flex-shrink: 0;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        @media (max-width: 576px) {
            .payment-detail-row {
                align-items: flex-start;
            }

            .payment-value-group {
                flex-wrap: wrap;
            }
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
                <h3>Payment</h3>
                <p>Complete your booking payment.</p>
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

        <div class="payment-container">

            <!-- HEADING -->
            <div class="payment-heading">
                <a href="{{ route('penyewa.riwayat') }}" class="back-link">
                    ← Back to My Bookings
                </a>

                <h1>Complete Your Payment</h1>
                <p>Choose your payment method and upload the proof of transaction.</p>
            </div>

            <!-- BOOKING SUMMARY -->
            <section class="payment-card">

                <h2>Booking Summary</h2>

                <div class="payment-info-row">
                    <span>Property</span>
                    <strong>{{ $booking->property_name }}</strong>
                </div>

                <div class="payment-info-row">
                    <span>Location</span>
                    <strong>{{ $booking->property_location }}</strong>
                </div>

                <div class="payment-info-row">
                    <span>Room</span>
                    <strong>{{ $booking->room_name }}</strong>
                </div>

                <div class="payment-info-row">
                    <span>Start Date</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                    </strong>
                </div>

                <div class="payment-info-row">
                    <span>Duration</span>
                    <strong>{{ $booking->duration }} Month(s)</strong>
                </div>

                <div class="payment-total">
                    <span>Total Payment</span>
                    <strong>
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </strong>
                </div>

            </section>

            <!-- PAYMENT FORM -->
            <form
                action="{{ route('penyewa.payment.store', $booking->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="payment-form"
            >
                @csrf

                <!-- PAYMENT METHOD -->
                <div class="payment-method-group">
                    <label for="payment_method">Choose Payment Method</label>

                    <select name="payment_method" id="payment_method" required>
                        <option value="">-- Select Payment Method --</option>

                        <option value="bank_transfer"
                            {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                            Bank Transfer
                        </option>

                        <option value="e_wallet"
                            {{ old('payment_method') == 'e_wallet' ? 'selected' : '' }}>
                            E-Wallet
                        </option>

                        <option value="qris"
                            {{ old('payment_method') == 'qris' ? 'selected' : '' }}>
                            QRIS
                        </option>
                    </select>

                    @error('payment_method')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- PAYMENT INFORMATION -->
                <section class="bank-card">

                    <div class="bank-card-heading">
                        <div class="bank-icon">▤</div>

                        <div>
                            <h2 id="method-title">Payment Information</h2>
                            <p id="method-subtitle">
                                Select a payment method to see its information.
                            </p>
                        </div>
                    </div>

                    <div class="method-information">
                        <h3 id="method-detail-title">Payment Details</h3>

                        <div id="method-description" class="method-description">
                            Please select your preferred payment method above.
                        </div>
                    </div>

                    <div class="bank-note">
                        Make sure you use the correct payment destination and transfer the exact amount shown in your booking summary.
                    </div>

                </section>

                <!-- PAYMENT INSTRUCTIONS -->
                <section class="payment-instructions">

                    <h2>Payment Instructions</h2>

                    <ol>
                        <li>Choose one of the available payment methods.</li>
                        <li>Follow the payment instructions provided for your selected method.</li>
                        <li>Make sure the transferred amount matches the booking total.</li>
                        <li>Take a screenshot or photo of your transaction receipt.</li>
                        <li>Upload your payment proof using the form below.</li>
                        <li>Wait for the property owner to verify your payment.</li>
                    </ol>

                </section>

                <!-- PAYMENT PROOF -->
                <div class="form-group">
                    <label for="proof">Upload Payment Proof</label>

                    <input
                        type="file"
                        id="proof"
                        name="proof"
                        accept="image/jpeg,image/png,image/jpg"
                        required
                    >

                    <small>Upload JPG or PNG. Maximum file size 2 MB.</small>

                    @error('proof')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-confirm-payment">
                    Submit Payment
                </button>

                <p class="payment-reminder">
                    Your payment will remain pending until the property owner confirms your payment.
                </p>

                <a href="{{ route('penyewa.riwayat') }}" class="payment-back-link">
                    Cancel and Back to My Bookings
                </a>

            </form>

        </div>

    </main>
</div>

<script>
    const paymentMethod = document.getElementById('payment_method');
    const methodTitle = document.getElementById('method-title');
    const methodSubtitle = document.getElementById('method-subtitle');
    const detailTitle = document.getElementById('method-detail-title');
    const methodDescription = document.getElementById('method-description');

    // Membuat baris informasi pembayaran
    function createDetailRow(label, value, canCopy = false) {
        const row = document.createElement('div');
        row.className = 'payment-detail-row';

        const labelElement = document.createElement('span');
        labelElement.className = 'payment-detail-label';
        labelElement.textContent = label;

        const valueGroup = document.createElement('div');
        valueGroup.className = 'payment-value-group';

        const valueElement = document.createElement('strong');
        valueElement.className = 'payment-detail-value';
        valueElement.textContent = value;

        valueGroup.appendChild(valueElement);

        if (canCopy) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'copy-account-btn';
            button.textContent = 'Copy';

            button.addEventListener('click', () => {
                copyPaymentValue(value, button);
            });

            valueGroup.appendChild(button);
        }

        row.appendChild(labelElement);
        row.appendChild(valueGroup);

        return row;
    }

    // Menyalin nomor pembayaran
    async function copyPaymentValue(value, button) {
        try {
            await navigator.clipboard.writeText(value);
        } catch (error) {
            const temporaryInput = document.createElement('textarea');
            temporaryInput.value = value;
            document.body.appendChild(temporaryInput);
            temporaryInput.select();
            document.execCommand('copy');
            temporaryInput.remove();
        }

        const originalText = button.textContent;
        button.textContent = 'Copied!';

        setTimeout(() => {
            button.textContent = originalText;
        }, 2000);
    }

    // Menampilkan informasi Bank Transfer
    function showBankTransfer() {
        methodTitle.textContent = 'Bank Transfer Information';
        methodSubtitle.textContent = 'Transfer using your preferred bank.';
        detailTitle.textContent = 'Bank Account Details';

        methodDescription.innerHTML = '';

        methodDescription.appendChild(
            createDetailRow('Bank Name', 'BCA')
        );

        methodDescription.appendChild(
            createDetailRow('Account Number', '123456789012', true)
        );

        methodDescription.appendChild(
            createDetailRow('Account Holder', 'Andi Pratama')
        );
    }

    // Menampilkan informasi E-Wallet
    function showEWallet() {
        methodTitle.textContent = 'E-Wallet Information';
        methodSubtitle.textContent = 'Choose your preferred digital wallet.';
        detailTitle.textContent = 'E-Wallet Account Details';

        methodDescription.innerHTML = '';

        const wallets = [
            {
                name: 'DANA',
                number: '081234567890',
                holder: 'Andi Pratama'
            },
            {
                name: 'ShopeePay',
                number: '082345678901',
                holder: 'Andi Pratama'
            },
            {
                name: 'OVO',
                number: '085678901234',
                holder: 'Andi Pratama'
            },
            {
                name: 'GoPay',
                number: '087890123456',
                holder: 'Andi Pratama'
            }
        ];

        wallets.forEach(wallet => {
            const walletSection = document.createElement('div');
            walletSection.className = 'wallet-detail';

            const heading = document.createElement('h4');
            heading.textContent = wallet.name;

            walletSection.appendChild(heading);

            walletSection.appendChild(
                createDetailRow('Phone Number', wallet.number, true)
            );

            walletSection.appendChild(
                createDetailRow('Account Holder', wallet.holder)
            );

            methodDescription.appendChild(walletSection);
        });
    }

    // Menampilkan QRIS
    function showQRIS() {
        methodTitle.textContent = 'QRIS Information';
        methodSubtitle.textContent = 'Scan the QR code using a supported payment application.';
        detailTitle.textContent = 'QRIS Payment';

        methodDescription.innerHTML = `
            <div class="qris-wrapper">

                <div class="qris-image">
                    <svg viewBox="0 0 210 210"
                         xmlns="http://www.w3.org/2000/svg"
                         aria-label="QR code">

                        <rect width="210" height="210" fill="#ffffff"/>

                        <g fill="#111827">
                            <path d="M10 10h60v60H10z M20 20v40h40V20z"/>
                            <path d="M30 30h20v20H30z" fill="#ffffff"/>

                            <path d="M140 10h60v60h-60z M150 20v40h40V20z"/>
                            <path d="M160 30h20v20h-20z" fill="#ffffff"/>

                            <path d="M10 140h60v60H10z M20 150v40h40v-40z"/>
                            <path d="M30 160h20v20H30z" fill="#ffffff"/>

                            <path d="
                                M80 10h10v10H80z M100 10h10v20h-10z
                                M80 30h10v10H80z M90 40h10v10H90z
                                M110 40h10v10h-10z M80 60h20v10H80z
                                M100 70h10v10h-10z M120 80h10v10h-10z
                                M80 90h10v10H80z M100 90h20v10h-20z
                                M130 90h10v10h-10z M150 90h10v10h-10z
                                M170 90h10v10h-10z M190 90h10v10h-10z
                                M10 80h10v10H10z M30 90h10v10H30z
                                M50 80h10v10H50z M60 100h10v10H60z
                                M20 110h10v10H20z M40 120h10v10H40z
                                M80 120h10v10H80z M100 110h10v10h-10z
                                M120 120h10v10h-10z M140 110h10v10h-10z
                                M160 120h10v10h-10z M180 110h10v10h-10z
                                M90 140h10v10H90z M110 140h10v10h-10z
                                M130 140h10v10h-10z M150 140h10v10h-10z
                                M180 140h10v10h-10z M80 160h10v10H80z
                                M100 160h10v10h-10z M120 160h10v10h-10z
                                M140 160h10v10h-10z M160 170h10v10h-10z
                                M180 160h10v10h-10z M80 190h10v10H80z
                                M100 180h10v10h-10z M120 190h10v10h-10z
                                M140 180h10v10h-10z M190 190h10v10h-10z
                            "/>
                        </g>
                    </svg>
                </div>

                <p class="qris-caption">Andi Pratama</p>

            </div>
        `;
    }

    // Mengganti informasi sesuai metode pembayaran
    function updatePaymentInformation() {
        const selectedMethod = paymentMethod.value;

        if (selectedMethod === 'bank_transfer') {
            showBankTransfer();
        } else if (selectedMethod === 'e_wallet') {
            showEWallet();
        } else if (selectedMethod === 'qris') {
            showQRIS();
        } else {
            methodTitle.textContent = 'Payment Information';
            methodSubtitle.textContent = 'Select a payment method to see its information.';
            detailTitle.textContent = 'Payment Details';
            methodDescription.textContent = 'Please select your preferred payment method above.';
        }
    }

    paymentMethod.addEventListener('change', updatePaymentInformation);

    // Menampilkan metode yang dipilih setelah halaman dimuat
    updatePaymentInformation();
</script>

</body>
</html>
