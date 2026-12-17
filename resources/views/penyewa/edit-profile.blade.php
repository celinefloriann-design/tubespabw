
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Homify</title>
    @vite(['resources/css/dashboard.css', 'resources/css/profile.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Homify<span>.</span></h2>
            <p>Find your comfortable place</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('penyewa.dashboard') }}" class="menu-item">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('penyewa.riwayat') }}" class="menu-item">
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

    <main class="main-content">

        <header class="topbar">
            <div>
                <h3>Edit Profile</h3>
                <p>Update your personal information.</p>
            </div>

            <a href="{{ route('penyewa.profile') }}" class="user-info">
                @if(auth()->user()->photo)
                    <img
                        src="{{ asset('storage/' . auth()->user()->photo) }}"
                        class="user-avatar"
                        alt="Profile Photo"
                    >
                @else
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif

                <div class="user-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>My Account</small>
                </div>
            </a>
        </header>

        <section class="profile-page">

            <div class="profile-heading">
                <div>
                    <h1>Edit Your Profile</h1>
                    <p>Make changes to your account information below.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="profile-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="profile-errors">
                    <strong>Please check the following information:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('penyewa.profile.update') }}"
                method="POST"
                enctype="multipart/form-data"
                class="profile-card edit-profile-form"
            >
                @csrf

                <div class="edit-photo-section">

                    <div class="profile-avatar">

                        @if(auth()->user()->photo)
                            <img
                                id="photoPreview"
                                src="{{ asset('storage/' . auth()->user()->photo) }}"
                                alt="Profile Photo"
                            >
                            <span id="photoInitial" style="display:none;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @else
                            <img
                                id="photoPreview"
                                src=""
                                alt="Profile Photo"
                                style="display:none;"
                            >
                            <span id="photoInitial">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @endif

                    </div>

                    <div class="photo-upload">
                        <strong>Profile Photo</strong>
                        <p>JPG, JPEG, PNG or WEBP. Maximum 2 MB.</p>

                        <label for="photo" class="change-photo-button">
                            Change Photo
                        </label>

                        <input
                            type="file"
                            name="photo"
                            id="photo"
                            accept="image/jpeg,image/png,image/webp"
                        >
                    </div>

                </div>

                <div class="profile-divider"></div>

                <div class="edit-fields">

                    <div class="edit-field">
                        <label for="name">Full Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', auth()->user()->name) }}"
                            placeholder="Enter your full name"
                            required
                        >
                    </div>

                    <div class="edit-field">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email) }}"
                            placeholder="Enter your email address"
                            required
                        >
                    </div>

                    <div class="edit-field">
                        <label for="account_type">Account Type</label>
                        <input
                            type="text"
                            id="account_type"
                            value="Renter"
                            disabled
                        >
                    </div>

                </div>

                <div class="profile-actions">
                    <a href="{{ route('penyewa.profile') }}" class="cancel-button">
                        Cancel
                    </a>

                    <button type="submit" class="edit-profile-button">
                        Save Changes
                    </button>
                </div>

            </form>

        </section>

    </main>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photoPreview');
        const photoInitial = document.getElementById('photoInitial');

        photoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (file) {
                photoPreview.src = URL.createObjectURL(file);
                photoPreview.style.display = 'block';
                photoInitial.style.display = 'none';
            }
        });
    });
</script>

</body>
</html>
